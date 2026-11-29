<?php

namespace App\View\Composers;

use App\Models\Activity;
use App\Models\Divisi;
use App\Models\OrganizationProfile;
use App\Models\Pengurus;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicLayoutComposer
{
    /**
     * Bind shared navigation and footer data to public layout views.
     */
    public function compose(View $view): void
    {
        $navProfile = OrganizationProfile::current();

        $navPengurusCount = Schema::hasTable('pengurus')
            ? Pengurus::query()->where('is_active', true)->count()
            : 0;

        $navActivities = Schema::hasTable('activities')
            ? Activity::active()->ordered()->take(3)->get()
            : collect();

        $navActivitiesCount = Schema::hasTable('activities')
            ? Activity::active()->count()
            : 0;

        $navActivityCategoryCount = Schema::hasTable('activities')
            ? Activity::active()->whereNotNull('category')->distinct('category')->count('category')
            : 0;

        $navDivisis = Schema::hasTable('divisis')
            ? Divisi::query()->where('is_active', true)->orderBy('nama')->get()->map(fn (Divisi $divisi): object => (object) [
                'title' => $divisi->nama,
                'desc' => filled($divisi->deskripsi) ? $divisi->deskripsi : null,
                'image_url' => filled($divisi->image_url) ? $divisi->image_url : asset('images/no-image.jpg'),
                'url' => '#divisi',
            ])
            : collect();

        $view->with([
            'navProfile' => $navProfile,
            'profile' => $view->getData()['profile'] ?? $navProfile,
            'navPengurusCount' => $navPengurusCount,
            'navActivities' => $navActivities,
            'navActivitiesCount' => $navActivitiesCount,
            'navActivityCategoryCount' => $navActivityCategoryCount,
            'navFeaturedActivity' => $navActivities->first(),
            'navDivisis' => $navDivisis,
        ]);
    }
}
