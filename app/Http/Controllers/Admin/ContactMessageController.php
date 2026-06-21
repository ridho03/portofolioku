<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    private const STATUSES = ['unread', 'read', 'replied', 'archived'];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
        ]);

        $search = trim((string) ($filters['q'] ?? ''));
        $status = $filters['status'] ?? null;

        $messages = ContactMessage::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function ($subQuery) use ($term): void {
                    $subQuery
                        ->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('subject', 'like', $term)
                        ->orWhere('message', 'like', $term);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statusCounts = ContactMessage::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.messages.index', [
            'messages' => $messages,
            'statusCounts' => $statusCounts,
            'totalMessages' => ContactMessage::query()->count(),
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === 'unread') {
            $message->update([
                'status' => 'read',
                'read_at' => now(),
            ]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ], [
            'status.required' => 'Status pesan wajib dipilih.',
            'status.in' => 'Status pesan yang dipilih tidak valid.',
        ]);

        $this->applyStatus($message, $data['status']);

        return back()->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'message_ids' => ['required', 'array', 'min:1'],
            'message_ids.*' => ['integer', 'distinct', 'exists:contact_messages,id'],
            'action' => ['required', Rule::in(['mark_read', 'mark_unread', 'archive', 'delete'])],
        ], [
            'message_ids.required' => 'Pilih minimal satu pesan terlebih dahulu.',
            'message_ids.min' => 'Pilih minimal satu pesan terlebih dahulu.',
            'message_ids.*.exists' => 'Salah satu pesan yang dipilih sudah tidak tersedia.',
            'action.required' => 'Pilih tindakan massal.',
            'action.in' => 'Tindakan massal tidak valid.',
        ]);

        $messages = ContactMessage::query()
            ->whereIn('id', $data['message_ids'])
            ->get();

        DB::transaction(function () use ($messages, $data): void {
            if ($data['action'] === 'delete') {
                ContactMessage::query()
                    ->whereIn('id', $messages->modelKeys())
                    ->delete();

                return;
            }

            $targetStatus = match ($data['action']) {
                'mark_read' => 'read',
                'mark_unread' => 'unread',
                'archive' => 'archived',
            };

            $messages->each(fn (ContactMessage $message) => $this->applyStatus($message, $targetStatus));
        });

        $message = match ($data['action']) {
            'mark_read' => 'Pesan terpilih berhasil ditandai sudah dibaca.',
            'mark_unread' => 'Pesan terpilih berhasil ditandai belum dibaca.',
            'archive' => 'Pesan terpilih berhasil diarsipkan.',
            'delete' => 'Pesan terpilih berhasil dihapus.',
        };

        return back()->with('success', $message);
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }

    private function applyStatus(ContactMessage $message, string $status): void
    {
        $message->update([
            'status' => $status,
            'read_at' => in_array($status, ['read', 'replied', 'archived'], true)
                ? ($message->read_at ?? now())
                : null,
            'replied_at' => $status === 'replied'
                ? ($message->replied_at ?? now())
                : $message->replied_at,
        ]);
    }
}
