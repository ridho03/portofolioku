<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('frontend.contact');
    }

    public function store(ContactMessageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['website']);

        $data['ip_hash'] = hash('sha256', (string) $request->ip().config('app.key'));
        $data['user_agent'] = mb_substr((string) $request->userAgent(), 0, 500);
        $data['status'] = 'unread';

        ContactMessage::query()->create($data);

        return back()->with('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi saya.');
    }
}
