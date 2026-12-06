<x-layouts::public :title="'SEMAR RIMBA — Mahasiswa Pecinta Alam Politeknik STIA LAN Bandung'">
    @include('partials.homepage.intro-curtain')

    @include('partials.homepage.hero', ['heroBanners' => $heroBanners ?? collect()])

    @include('partials.homepage.tentang', ['profile' => $profile ?? null])

    @include('partials.homepage.rangkaian')

    @include('partials.homepage.kegiatan', ['kegiatanSlides' => $kegiatanSlides ?? []])

    @include('partials.homepage.divisi', ['divisis' => $divisis ?? collect()])

    @include('partials.homepage.medsos', ['profile' => $profile ?? null])
</x-layouts::public>
