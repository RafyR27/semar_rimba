<?php

use App\Models\Activity;
use App\Models\Divisi;
use App\Models\Pengurus;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'name' => 'Admin Utama',
        'email' => 'admin@semarrimba.test',
        'email_verified_at' => now(),
        'role' => 'admin',
    ]);
});

test('public kegiatan search matches title and location case-insensitively', function () {
    Activity::create([
        'title' => 'Ekspedisi Gunung Merbabu',
        'slug' => 'ekspedisi-gunung-merbabu',
        'category' => 'Ekspedisi',
        'location' => 'Boyolali, Jawa Tengah',
        'event_date' => '2026-10-10',
        'description' => 'Pendakian jalur Selo.',
        'image_url' => 'https://res.cloudinary.com/demo/image/upload/merbabu.jpg',
        'image_public_id' => 'activities/merbabu',
        'status' => 'published',
        'is_active' => true,
        'order' => 1,
    ]);

    Activity::create([
        'title' => 'Diklat Navigasi Darat',
        'slug' => 'diklat-navigasi-darat',
        'category' => 'Diklat',
        'location' => 'Bandung, Jawa Barat',
        'event_date' => '2026-10-15',
        'description' => 'Pelatihan kompas dan peta.',
        'image_url' => 'https://res.cloudinary.com/demo/image/upload/diklat.jpg',
        'image_public_id' => 'activities/diklat',
        'status' => 'published',
        'is_active' => true,
        'order' => 2,
    ]);

    $this->get(route('kegiatan', ['search' => 'mErBaBu']))
        ->assertOk()
        ->assertViewHas('activities', fn ($activities) => $activities->pluck('title')->all() === ['Ekspedisi Gunung Merbabu']);

    $this->get(route('kegiatan', ['search' => 'BANDUNG']))
        ->assertOk()
        ->assertViewHas('activities', fn ($activities) => $activities->pluck('title')->all() === ['Diklat Navigasi Darat']);
});

test('admin user management search matches name and email case-insensitively', function () {
    User::factory()->create([
        'name' => 'Siti Rimbawan',
        'email' => 'Siti.Rimba@semarrimba.test',
        'role' => 'staff',
    ]);

    User::factory()->create([
        'name' => 'Andi Penulis',
        'email' => 'andi@semarrimba.test',
        'role' => 'penulis',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.users-management.index', ['search' => 'siti rimbawan']))
        ->assertOk()
        ->assertSee('Siti Rimbawan')
        ->assertDontSee('Andi Penulis');

    $this->actingAs($this->admin)
        ->get(route('admin.users-management.index', ['search' => 'ANDI@SEMARRIMBA']))
        ->assertOk()
        ->assertSee('Andi Penulis')
        ->assertDontSee('Siti Rimbawan');
});

test('admin divisi search matches nama case-insensitively', function () {
    Divisi::factory()->create([
        'nama' => 'Gunung Hutan',
        'is_active' => true,
    ]);

    Divisi::factory()->create([
        'nama' => 'Panjat Tebing',
        'is_active' => true,
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.divisi.index', ['search' => 'gunung HUTAN']))
        ->assertOk()
        ->assertSee('Gunung Hutan')
        ->assertDontSee('Panjat Tebing');
});

test('admin pengurus search matches nama, nim, and jabatan case-insensitively', function () {
    Pengurus::factory()->create([
        'nama' => 'Raka Pratama',
        'nim' => 'SR-2026-AB',
        'jabatan' => 'Ketua Umum',
        'is_active' => true,
    ]);

    Pengurus::factory()->create([
        'nama' => 'Nadia Putri',
        'nim' => 'SR-2026-CD',
        'jabatan' => 'Sekretaris',
        'is_active' => true,
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.pengurus.index', ['search' => 'raka']))
        ->assertOk()
        ->assertSee('Raka Pratama')
        ->assertDontSee('Nadia Putri');

    $this->actingAs($this->admin)
        ->get(route('admin.pengurus.index', ['search' => 'sr-2026-cd']))
        ->assertOk()
        ->assertSee('Nadia Putri')
        ->assertDontSee('Raka Pratama');

    $this->actingAs($this->admin)
        ->get(route('admin.pengurus.index', ['search' => 'KETUA UMUM']))
        ->assertOk()
        ->assertSee('Raka Pratama')
        ->assertDontSee('Nadia Putri');
});
