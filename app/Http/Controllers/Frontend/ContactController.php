<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('frontend.contact', [
            'contactProfile' => Profile::query()->first(),
            'contactSocialLinks' => SocialLink::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function store(ContactMessageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['website']);

        $data['ip_hash'] = hash(
            'sha256',
            (string) $request->ip().config('app.key')
        );
        $data['user_agent'] = mb_substr((string) $request->userAgent(), 0, 500);
        $data['status'] = 'unread';

        try {
            ContactMessage::query()->create($data);
        } catch (Throwable $exception) {
            Log::error('Pesan kontak gagal disimpan.', [
                'email' => $data['email'] ?? null,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Pesan belum berhasil dikirim. Silakan coba kembali beberapa saat lagi.');
        }

        return back()->with(
            'success',
            'Pesan berhasil dikirim. Terima kasih telah menghubungi saya.'
        );
    }
}
