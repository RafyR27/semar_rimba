<?php

use App\Models\Divisi;
use App\Models\Pengurus;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Http\UploadedFile;
use Mockery\MockInterface;

test('admin can store, update, and delete divisi with image', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $this->mock(CloudinaryService::class, function (MockInterface $mock) {
        $mock->shouldReceive('upload')
            ->once()
            ->withArgs(fn ($file, string $folder) => $folder === 'divisi')
            ->andReturn([
                'secure_url' => 'https://res.cloudinary.com/demo/image/upload/divisi-1.jpg',
                'public_id' => 'divisi/divisi-1',
            ]);

        $mock->shouldReceive('upload')
            ->once()
            ->withArgs(fn ($file, string $folder) => $folder === 'divisi')
            ->andReturn([
                'secure_url' => 'https://res.cloudinary.com/demo/image/upload/divisi-2.jpg',
                'public_id' => 'divisi/divisi-2',
            ]);

        $mock->shouldReceive('destroy')
            ->once()
            ->with('divisi/divisi-1')
            ->andReturn(true);

        $mock->shouldReceive('destroy')
            ->once()
            ->with('divisi/divisi-2')
            ->andReturn(true);
    });

    $this->actingAs($admin)
        ->post(route('admin.divisi.store'), [
            'nama' => 'Gunung Hutan Test',
            'deskripsi' => 'Divisi ekspedisi gunung hutan.',
            'image' => UploadedFile::fake()->image('gunung.jpg'),
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.divisi.index'));

    $divisi = Divisi::query()->where('nama', 'Gunung Hutan Test')->firstOrFail();

    expect($divisi->image_url)->toBe('https://res.cloudinary.com/demo/image/upload/divisi-1.jpg')
        ->and($divisi->image_public_id)->toBe('divisi/divisi-1');

    $this->actingAs($admin)
        ->put(route('admin.divisi.update', $divisi), [
            'nama' => 'Gunung Hutan Test',
            'deskripsi' => 'Deskripsi diperbarui.',
            'image' => UploadedFile::fake()->image('gunung-baru.png'),
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.divisi.index'));

    $divisi->refresh();

    expect($divisi->image_url)->toBe('https://res.cloudinary.com/demo/image/upload/divisi-2.jpg')
        ->and($divisi->image_public_id)->toBe('divisi/divisi-2');

    $this->actingAs($admin)
        ->delete(route('admin.divisi.destroy', $divisi))
        ->assertRedirect(route('admin.divisi.index'));

    $this->assertDatabaseMissing('divisis', ['id' => $divisi->id]);
});

test('staff can store, update, and delete pengurus with image', function () {
    $staff = User::factory()->create([
        'role' => 'staff',
        'email_verified_at' => now(),
    ]);

    $this->mock(CloudinaryService::class, function (MockInterface $mock) {
        $mock->shouldReceive('upload')
            ->once()
            ->withArgs(fn ($file, string $folder) => $folder === 'pengurus')
            ->andReturn([
                'secure_url' => 'https://res.cloudinary.com/demo/image/upload/pengurus-1.jpg',
                'public_id' => 'pengurus/pengurus-1',
            ]);

        $mock->shouldReceive('upload')
            ->once()
            ->withArgs(fn ($file, string $folder) => $folder === 'pengurus')
            ->andReturn([
                'secure_url' => 'https://res.cloudinary.com/demo/image/upload/pengurus-2.jpg',
                'public_id' => 'pengurus/pengurus-2',
            ]);

        $mock->shouldReceive('destroy')
            ->once()
            ->with('pengurus/pengurus-1')
            ->andReturn(true);

        $mock->shouldReceive('destroy')
            ->once()
            ->with('pengurus/pengurus-2')
            ->andReturn(true);
    });

    $this->actingAs($staff)
        ->post(route('staff.pengurus.store'), [
            'nama' => 'Budi Santoso',
            'nim' => '2401001',
            'jabatan' => 'Ketua Umum',
            'angkatan' => '2024',
            'image' => UploadedFile::fake()->image('budi.jpg'),
            'is_active' => 1,
        ])
        ->assertRedirect(route('staff.pengurus.index'));

    $pengurus = Pengurus::query()->where('nim', '2401001')->firstOrFail();

    expect($pengurus->image_url)->toBe('https://res.cloudinary.com/demo/image/upload/pengurus-1.jpg')
        ->and($pengurus->image_public_id)->toBe('pengurus/pengurus-1');

    $this->actingAs($staff)
        ->put(route('staff.pengurus.update', $pengurus), [
            'nama' => 'Budi Santoso',
            'nim' => '2401001',
            'jabatan' => 'Ketua Umum',
            'angkatan' => '2024',
            'image' => UploadedFile::fake()->image('budi-baru.png'),
            'is_active' => 1,
        ])
        ->assertRedirect(route('staff.pengurus.index'));

    $pengurus->refresh();

    expect($pengurus->image_url)->toBe('https://res.cloudinary.com/demo/image/upload/pengurus-2.jpg')
        ->and($pengurus->image_public_id)->toBe('pengurus/pengurus-2');

    $this->actingAs($staff)
        ->delete(route('staff.pengurus.destroy', $pengurus))
        ->assertRedirect(route('staff.pengurus.index'));

    $this->assertDatabaseMissing('pengurus', ['id' => $pengurus->id]);
});

test('divisi and pengurus reject non-image uploads', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($admin)
        ->post(route('admin.divisi.store'), [
            'nama' => 'Divisi File Salah',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'is_active' => 1,
        ])
        ->assertSessionHasErrors('image');

    $this->actingAs($admin)
        ->post(route('admin.pengurus.store'), [
            'nama' => 'Pengurus File Salah',
            'jabatan' => 'Sekretaris',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'is_active' => 1,
        ])
        ->assertSessionHasErrors('image');
});
