<x-layouts::public :title="'Kegiatan & Jejak Operasional — SEMAR RIMBA Politeknik STIA LAN Bandung'">
    @include('partials.kegiatan.hero', [
        'totalActivities' => $totalActivities,
        'categories' => $categories,
        'selectedCategory' => $selectedCategory,
        'searchQuery' => $searchQuery,
    ])

    @include('partials.kegiatan.katalog', [
        'activities' => $activities,
        'selectedCategory' => $selectedCategory,
        'searchQuery' => $searchQuery,
    ])

    @include('partials.homepage.medsos')
</x-layouts::public>
