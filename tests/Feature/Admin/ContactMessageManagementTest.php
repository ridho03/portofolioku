<?php

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();

    $this->admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);
});

it('menampilkan jumlah pesan belum dibaca pada menu administrator', function (): void {
    ContactMessage::query()->create([
        'name' => 'Pengunjung',
        'email' => 'visitor@example.com',
        'subject' => 'Peluang kolaborasi',
        'message' => 'Saya ingin berdiskusi mengenai proyek IoT.',
        'status' => 'unread',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.messages.index'))
        ->assertSuccessful()
        ->assertSee('Pesan Kontak')
        ->assertSee('Peluang kolaborasi');
});

it('dapat menandai beberapa pesan sebagai sudah dibaca', function (): void {
    $messages = collect([
        ContactMessage::query()->create([
            'name' => 'Pengunjung Satu',
            'email' => 'one@example.com',
            'subject' => 'Pesan satu',
            'message' => 'Isi pesan pertama.',
            'status' => 'unread',
        ]),
        ContactMessage::query()->create([
            'name' => 'Pengunjung Dua',
            'email' => 'two@example.com',
            'subject' => 'Pesan dua',
            'message' => 'Isi pesan kedua.',
            'status' => 'unread',
        ]),
    ]);

    $this->actingAs($this->admin)
        ->post(route('admin.messages.bulk'), [
            'message_ids' => $messages->pluck('id')->all(),
            'action' => 'mark_read',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    foreach ($messages as $message) {
        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => 'read',
        ]);
    }
});

it('menolak tindakan massal tanpa pesan terpilih', function (): void {
    $this->actingAs($this->admin)
        ->from(route('admin.messages.index'))
        ->post(route('admin.messages.bulk'), [
            'message_ids' => [],
            'action' => 'archive',
        ])
        ->assertRedirect(route('admin.messages.index'))
        ->assertSessionHasErrors('message_ids');
});
