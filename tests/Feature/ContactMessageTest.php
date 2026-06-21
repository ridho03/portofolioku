<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\ContactMessage;

uses(RefreshDatabase::class);

it('menyimpan pesan kontak yang valid', function () {
    $response = $this->post(route('contact.store'), [
        'name' => 'Pengunjung',
        'email' => 'visitor@example.com',
        'phone' => '081234567890',
        'subject' => 'Permintaan Kolaborasi',
        'message' => 'Saya ingin berdiskusi mengenai proyek IoT dan aplikasi web.',
        'website' => '',
    ]);

    $response->assertRedirect();
    expect(ContactMessage::query()->where('email', 'visitor@example.com')->exists())->toBeTrue();
});

it('menolak honeypot spam', function () {
    $response = $this->post(route('contact.store'), [
        'name' => 'Bot',
        'email' => 'bot@example.com',
        'subject' => 'Spam',
        'message' => 'Pesan spam otomatis.',
        'website' => 'https://spam.example.com',
    ]);

    $response->assertSessionHasErrors('website');
});
