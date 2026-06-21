<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FileUploadService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class CrudController extends Controller
{
    public function index(Request $request, string $module): View
    {
        $config = $this->config($module);
        $modelClass = $config['model'];

        $query = $modelClass::query();

        if (! empty($config['with'])) {
            $query->with($config['with']);
        }

        if ($request->filled('q') && ! empty($config['search'])) {
            $term = trim($request->string('q')->toString());

            $query->where(function ($subQuery) use ($config, $term): void {
                foreach ($config['search'] as $index => $column) {
                    $method = $index === 0 ? 'where' : 'orWhere';
                    $subQuery->{$method}($column, 'like', '%'.$term.'%');
                }
            });
        }

        [$orderColumn, $orderDirection] = $config['order_by'] ?? ['id', 'desc'];

        $items = $query
            ->orderBy($orderColumn, $orderDirection)
            ->paginate(15)
            ->withQueryString();

        return view('admin.crud.index', compact('module', 'config', 'items'));
    }

    public function create(string $module): View
    {
        $config = $this->config($module);

        return view('admin.crud.form', [
            'module' => $module,
            'config' => $config,
            'item' => null,
            'options' => $this->relationOptions($config),
        ]);
    }

    public function store(
        Request $request,
        string $module,
        FileUploadService $files
    ): RedirectResponse {
        $config = $this->config($module);
        $modelClass = $config['model'];
        $newUploads = [];

        try {
            $data = $this->validatedData($request, $config);
            [$data, $newUploads] = $this->prepareUploads(
                $request,
                $config,
                $files,
                $data
            );

            DB::transaction(function () use ($modelClass, $data): void {
                $modelClass::query()->create($data);
            });

            return redirect()
                ->route('admin.crud.index', $module)
                ->with('success', $config['title'].' berhasil ditambahkan.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (QueryException $exception) {
            $this->deleteUploadedFiles($files, $newUploads);
            $this->reportCrudFailure($exception, $module, 'store', $request);

            return back()
                ->withInput()
                ->with('error', $this->friendlyDatabaseMessage($exception));
        } catch (Throwable $exception) {
            $this->deleteUploadedFiles($files, $newUploads);
            $this->reportCrudFailure($exception, $module, 'store', $request);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Data belum dapat disimpan. Periksa kembali isian Anda lalu coba lagi.'
                );
        }
    }

    public function edit(string $module, int $item): View
    {
        $config = $this->config($module);
        $model = $config['model']::query()->findOrFail($item);

        return view('admin.crud.form', [
            'module' => $module,
            'config' => $config,
            'item' => $model,
            'options' => $this->relationOptions($config),
        ]);
    }

    public function update(
        Request $request,
        string $module,
        int $item,
        FileUploadService $files
    ): RedirectResponse {
        $config = $this->config($module);
        $model = $config['model']::query()->findOrFail($item);
        $newUploads = [];
        $oldUploads = [];

        try {
            $data = $this->validatedData($request, $config);
            [$data, $newUploads, $oldUploads] = $this->prepareUploads(
                $request,
                $config,
                $files,
                $data,
                $model
            );

            DB::transaction(function () use ($model, $data): void {
                $model->fill($data);
                $model->save();
            });

            $this->deleteUploadedFiles($files, $oldUploads);

            return redirect()
                ->route('admin.crud.index', $module)
                ->with('success', $config['title'].' berhasil diperbarui.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (QueryException $exception) {
            $this->deleteUploadedFiles($files, $newUploads);
            $this->reportCrudFailure($exception, $module, 'update', $request, $item);

            return back()
                ->withInput()
                ->with('error', $this->friendlyDatabaseMessage($exception));
        } catch (Throwable $exception) {
            $this->deleteUploadedFiles($files, $newUploads);
            $this->reportCrudFailure($exception, $module, 'update', $request, $item);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Perubahan belum dapat disimpan. Periksa kembali isian Anda lalu coba lagi.'
                );
        }
    }

    public function destroy(
        string $module,
        int $item,
        FileUploadService $files
    ): RedirectResponse {
        $config = $this->config($module);
        $model = $config['model']::query()->findOrFail($item);
        $paths = [];

        foreach ($config['fields'] as $name => $field) {
            if (($field['type'] ?? null) === 'file' && $model->{$name}) {
                $paths[] = $model->{$name};
            }
        }

        try {
            DB::transaction(function () use ($model): void {
                $model->delete();
            });

            $this->deleteUploadedFiles($files, $paths);

            return back()->with('success', $config['title'].' berhasil dihapus.');
        } catch (QueryException $exception) {
            Log::error('Gagal menghapus data CRUD.', [
                'module' => $module,
                'record_id' => $item,
                'message' => $exception->getMessage(),
            ]);

            return back()->with(
                'error',
                'Data tidak dapat dihapus karena masih digunakan oleh data lain.'
            );
        } catch (Throwable $exception) {
            Log::error('Gagal menghapus data CRUD.', [
                'module' => $module,
                'record_id' => $item,
                'message' => $exception->getMessage(),
            ]);

            return back()->with(
                'error',
                'Data belum dapat dihapus. Silakan coba kembali.'
            );
        }
    }

    private function config(string $module): array
    {
        $config = config('portfolio_crud.'.$module);

        abort_unless(is_array($config), 404);

        return $config;
    }

    private function validatedData(Request $request, array $config): array
    {
        $rules = [];
        $attributes = [];

        foreach ($config['fields'] as $name => $field) {
            $rules[$name] = $field['rules'] ?? ['nullable'];
            $attributes[$name] = mb_strtolower($field['label'] ?? str_replace('_', ' ', $name));
        }

        $data = $request->validate(
            $rules,
            $this->validationMessages(),
            $attributes
        );

        foreach ($config['fields'] as $name => $field) {
            $type = $field['type'] ?? 'text';

            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
                continue;
            }

            if ($name === 'sort_order') {
                $data[$name] = $request->filled($name)
                    ? (int) $request->input($name)
                    : (int) ($field['default'] ?? 0);
                continue;
            }

            if (array_key_exists($name, $data) && is_string($data[$name])) {
                $data[$name] = trim($data[$name]);
            }
        }

        return $data;
    }

    /**
     * Menyimpan file baru tanpa langsung menghapus file lama.
     * File lama baru dihapus setelah transaksi database berhasil.
     *
     * @return array{0: array, 1: array<int, string>, 2: array<int, string>}
     */
    private function prepareUploads(
        Request $request,
        array $config,
        FileUploadService $files,
        array $data,
        ?Model $model = null
    ): array {
        $newUploads = [];
        $oldUploads = [];

        foreach ($config['fields'] as $name => $field) {
            if (($field['type'] ?? null) !== 'file') {
                continue;
            }

            if (! $request->hasFile($name)) {
                unset($data[$name]);
                continue;
            }

            // Jangan pernah meneruskan objek UploadedFile ke Eloquent.
            unset($data[$name]);

            $path = $files->store(
                $request->file($name),
                $field['directory']
            );

            if ($path) {
                $data[$name] = $path;
                $newUploads[] = $path;
            }

            if ($model?->{$name}) {
                $oldUploads[] = $model->{$name};
            }
        }

        return [$data, $newUploads, $oldUploads];
    }

    private function deleteUploadedFiles(
        FileUploadService $files,
        array $paths
    ): void {
        foreach (array_unique(array_filter($paths)) as $path) {
            $files->delete($path);
        }
    }

    private function relationOptions(array $config): array
    {
        $options = [];

        foreach ($config['fields'] as $name => $field) {
            if (($field['type'] ?? null) !== 'select_relation') {
                continue;
            }

            $modelClass = $field['model'];
            $label = $field['option_label'];

            $options[$name] = $modelClass::query()
                ->orderBy($label)
                ->get(['id', $label]);
        }

        return $options;
    }

    private function validationMessages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'integer' => ':Attribute harus berupa bilangan bulat.',
            'numeric' => ':Attribute harus berupa angka.',
            'boolean' => ':Attribute memiliki nilai yang tidak valid.',
            'date' => ':Attribute harus berupa tanggal yang valid.',
            'after_or_equal' => ':Attribute tidak boleh lebih awal dari :date.',
            'gte' => ':Attribute harus lebih besar atau sama dengan :value.',
            'min.numeric' => ':Attribute minimal :min.',
            'max.numeric' => ':Attribute maksimal :max.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'url' => ':Attribute harus berupa alamat URL yang valid.',
            'email' => ':Attribute harus berupa alamat email yang valid.',
            'exists' => ':Attribute yang dipilih tidak tersedia.',
            'in' => ':Attribute yang dipilih tidak valid.',
            'image' => ':Attribute harus berupa gambar yang valid.',
            'mimes' => 'Format :attribute harus salah satu dari: :values.',
            'uploaded' => ':Attribute gagal diunggah. Silakan pilih file kembali.',
        ];
    }

    private function friendlyDatabaseMessage(QueryException $exception): string
    {
        $driverCode = (int) ($exception->errorInfo[1] ?? 0);
        $message = mb_strtolower($exception->getMessage());

        if ($driverCode === 1048 || str_contains($message, 'cannot be null')) {
            return 'Ada kolom wajib yang belum memiliki nilai. Periksa kembali formulir.';
        }

        if ($driverCode === 1062 || str_contains($message, 'duplicate entry')) {
            return 'Data dengan nilai yang sama sudah tersedia. Gunakan nilai lain.';
        }

        if (in_array($driverCode, [1451, 1452], true)) {
            return 'Data tidak dapat diproses karena berhubungan dengan data lain.';
        }

        return 'Data belum dapat diproses oleh database. Silakan periksa kembali formulir.';
    }

    private function reportCrudFailure(
        Throwable $exception,
        string $module,
        string $action,
        Request $request,
        ?int $recordId = null
    ): void {
        Log::error('Operasi CRUD gagal.', [
            'module' => $module,
            'action' => $action,
            'record_id' => $recordId,
            'user_id' => $request->user()?->getAuthIdentifier(),
            'message' => $exception->getMessage(),
            'exception' => $exception::class,
        ]);
    }
}
