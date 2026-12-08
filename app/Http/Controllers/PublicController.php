<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Berita;
use App\Models\Divisi;
use App\Models\Gallery;
use App\Models\HeroBanner;
use App\Models\OrganizationProfile;
use App\Models\Pengurus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Display the public homepage.
     */
    public function home(): View
    {
        $heroBanners = Schema::hasTable('hero_banners')
            ? HeroBanner::active()->ordered()->get()
            : collect();

        $featuredActivities = Schema::hasTable('activities')
            ? Activity::active()->ordered()->take(5)->get()
            : collect();

        $kegiatanSlides = $featuredActivities->isNotEmpty()
            ? $featuredActivities->map(fn (Activity $activity): array => [
                'title' => $activity->title,
                'category' => $activity->category,
                'location' => $activity->location,
                'event_date' => $activity->event_date?->translatedFormat('d M Y'),
                'description' => Str::limit(trim(strip_tags((string) $activity->description)), 240),
                'image_url' => filled($activity->image_url) ? $activity->image_url : asset('images/gambar1.webp'),
                'detail_url' => route('kegiatan.show', $activity->slug),
            ])->values()->all()
            : [
                [
                    'title' => 'Kegiatan Semar Rimba',
                    'category' => 'Kaderisasi',
                    'location' => 'Bandung',
                    'event_date' => null,
                    'description' => 'Proses kaderisasi wajib calon rimbawan baru untuk membentuk ketahanan mental, kedisiplinan korsa, dan penguasaan teknik dasar navigasi kompas-peta, bivak hujan tropis, manajemen perbekalan, serta survival lapangan.',
                    'image_url' => asset('images/gambar1.webp'),
                    'detail_url' => route('kegiatan'),
                ],
            ];

        $profile = OrganizationProfile::current();
        $divisis = Schema::hasTable('divisis')
            ? Divisi::query()->where('is_active', true)->orderBy('nama')->get()
            : collect();

        return view('welcome', [
            'heroBanners' => $heroBanners,
            'kegiatanSlides' => $kegiatanSlides,
            'profile' => $profile,
            'divisis' => $divisis,
        ]);
    }

    /**
     * Display the About page (/tentang).
     */
    public function tentang(): View
    {
        $profile = OrganizationProfile::current();

        $activeDivisis = Schema::hasTable('divisis')
            ? Divisi::query()->where('is_active', true)->orderBy('nama')->pluck('nama')
            : collect();

        $activePengurusCount = Schema::hasTable('pengurus')
            ? Pengurus::query()->where('is_active', true)->count()
            : 0;

        $pengurusGroups = Schema::hasTable('pengurus')
            ? Pengurus::query()
                ->with('divisi')
                ->where('is_active', true)
                ->orderBy('nama')
                ->get()
                ->groupBy(fn (Pengurus $member): string => $member->divisi?->nama ?? 'Pengurus Inti')
                ->sortKeysUsing(function (string $a, string $b): int {
                    if ($a === 'Pengurus Inti') {
                        return -1;
                    }
                    if ($b === 'Pengurus Inti') {
                        return 1;
                    }

                    return strcmp($a, $b);
                })
            : collect();

        $sejarahParagraphs = filled($profile?->sejarah)
            ? array_values(array_filter(
                array_map('trim', preg_split('/\R+/', (string) $profile->sejarah) ?: []),
                static fn (string $paragraph): bool => $paragraph !== '',
            ))
            : [];

        $galleries = Schema::hasTable('galleries')
            ? Gallery::active()->ordered()->take(8)->get()
            : collect();

        return view('tentang', [
            'profile' => $profile,
            'displayName' => $profile?->displayName() ?? OrganizationProfile::DEFAULT_NAME,
            'activeDivisis' => $activeDivisis,
            'activePengurusCount' => $activePengurusCount,
            'pengurusGroups' => $pengurusGroups,
            'sejarahParagraphs' => $sejarahParagraphs,
            'missionItems' => $profile?->missionItems() ?? [],
            'galleries' => $galleries,
        ]);
    }

    /**
     * Display the Divisions page (/divisi).
     */
    public function divisi(): View
    {
        $divisis = Schema::hasTable('divisis')
            ? Divisi::query()
                ->where('is_active', true)
                ->with(['pengurus' => fn ($query) => $query->where('is_active', true)->orderBy('nama')])
                ->orderBy('nama')
                ->get()
            : collect();

        return view('divisi', [
            'divisis' => $divisis,
        ]);
    }

    /**
     * Display the Gallery page (/galeri) or return paginated JSON items for infinite scroll.
     */
    public function galeri(Request $request): View|JsonResponse
    {
        $galleries = Gallery::active()->ordered()->paginate(9);
        $ratios = ['aspect-[4/3]', 'aspect-[4/5]', 'aspect-[4/3]', 'aspect-[4/4.2]', 'aspect-[4/3]', 'aspect-[4/4.6]'];

        if ($request->wantsJson() || $request->boolean('partial')) {
            $items = $galleries->getCollection()->values()->map(function (Gallery $gallery, int $index) use ($galleries, $ratios): array {
                $globalIndex = (($galleries->currentPage() - 1) * $galleries->perPage()) + $index;

                return [
                    'title' => $gallery->title,
                    'image_url' => filled($gallery->image_url) ? $gallery->image_url : asset('images/no-image.jpg'),
                    'ratio' => $ratios[$globalIndex % count($ratios)],
                ];
            });

            return response()->json([
                'items' => $items,
                'next_page_url' => $galleries->nextPageUrl(),
            ]);
        }

        return view('galeri', [
            'galleries' => $galleries,
            'ratios' => $ratios,
        ]);
    }

    /**
     * Display the Contact page (/kontak).
     */
    public function kontak(): View
    {
        $profile = OrganizationProfile::current();

        return view('kontak', [
            'profile' => $profile,
            'displayName' => $profile?->displayName() ?? OrganizationProfile::DEFAULT_NAME,
        ]);
    }

    /**
     * Display the public activities ledger page (/kegiatan).
     */
    public function kegiatan(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', 'Semua'));
        $searchQuery = trim((string) $request->query('search', ''));

        $baseQuery = Activity::active();
        $totalActivities = (clone $baseQuery)->count();
        $categories = (clone $baseQuery)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->values();

        $activities = Activity::active()
            ->when($selectedCategory !== '' && $selectedCategory !== 'Semua', function ($query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->when($searchQuery !== '', function ($query) use ($searchQuery): void {
                $pattern = '%'.mb_strtolower($searchQuery).'%';
                $query->where(function ($subQuery) use ($pattern): void {
                    $subQuery->whereRaw('LOWER(title) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(location) LIKE ?', [$pattern]);
                });
            })
            ->ordered()
            ->paginate(6)
            ->withQueryString();

        return view('kegiatan', [
            'activities' => $activities,
            'categories' => $categories,
            'totalActivities' => $totalActivities,
            'selectedCategory' => $selectedCategory !== '' ? $selectedCategory : 'Semua',
            'searchQuery' => $searchQuery,
        ]);
    }

    /**
     * Display a single activity or authorized preview.
     */
    public function kegiatanShow(Activity $activity): View
    {
        $status = $activity->status ?? ($activity->is_active ? 'published' : 'draft');
        $user = auth()->user();

        $canView = match (true) {
            $status === 'published' || $activity->is_active => true,
            $user === null => false,
            in_array($user->role, ['admin', 'staff'], true) => in_array($status, ['review', 'archived'], true),
            $user->role === 'penulis' => $activity->user_id === $user->id && in_array($status, ['draft', 'review', 'archived'], true),
            default => false,
        };

        abort_unless($canView, 404);

        return view('partials.kegiatan.show', [
            'activity' => $activity,
            'activityStatus' => $status,
        ]);
    }

    /**
     * Display a listing of published news for public visitors (/berita).
     */
    public function berita(): View
    {
        $beritas = Berita::query()
            ->published()
            ->latestPublished()
            ->paginate(6);

        return view('partials.berita.index', [
            'beritas' => $beritas,
        ]);
    }

    /**
     * Display a single published news entry or authorized preview.
     */
    public function beritaShow(Berita $berita): View
    {
        $status = $berita->status ?? ($berita->is_published ? 'published' : 'draft');
        $user = auth()->user();

        $canView = match (true) {
            $status === 'published' || $berita->is_published => true,
            $user === null => false,
            in_array($user->role, ['admin', 'staff'], true) => in_array($status, ['review', 'archived'], true),
            $user->role === 'penulis' => $berita->user_id === $user->id && in_array($status, ['draft', 'review', 'archived'], true),
            default => false,
        };

        abort_unless($canView, 404);

        $lainnya = Berita::query()
            ->published()
            ->whereKeyNot($berita->getKey())
            ->latestPublished()
            ->take(3)
            ->get();

        return view('partials.berita.show', [
            'berita' => $berita,
            'beritaStatus' => $status,
            'lainnya' => $lainnya,
        ]);
    }
}
