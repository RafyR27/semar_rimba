<?php

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
});

test('tentang page returns a successful response', function () {
    $response = $this->get(route('tentang'));

    $response->assertOk();
});

test('kegiatan page returns a successful response', function () {
    $response = $this->get(route('kegiatan'));

    $response->assertOk()
        ->assertSee('Buku Catatan Kegiatan');
});

test('divisi, galeri, and kontak pages return a successful response', function () {
    $this->get(route('divisi.index'))
        ->assertOk()
        ->assertSee('Divisi Operasional');

    $this->get(route('galeri.index'))
        ->assertOk()
        ->assertSee('Galeri Dokumentasi');

    $this->get(route('kontak.index'))
        ->assertOk()
        ->assertSee('Kontak');
});
