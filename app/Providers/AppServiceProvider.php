<?php

namespace App\Providers;

use App\View\Composers\PublicLayoutComposer;
use Carbon\CarbonImmutable;
use Illuminate\Database\Connectors\PostgresConnector;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('db.connector.pgsql', function () {
            return new class extends PostgresConnector
            {
                protected function getDsn(array $config): string
                {
                    $dsn = parent::getDsn($config);

                    $endpointId = $config['endpoint_id'] ?? null;

                    if (empty($endpointId) && ! empty($config['host']) && str_ends_with($config['host'], '.neon.tech')) {
                        $firstSegment = explode('.', $config['host'])[0] ?? '';

                        if (str_starts_with($firstSegment, 'ep-')) {
                            $endpointId = $firstSegment;
                        }
                    }

                    if (! empty($endpointId)) {
                        $escapedEndpointId = str_replace(['\\', "'"], ['\\\\', "\\'"], (string) $endpointId);
                        $dsn .= ";options='endpoint={$escapedEndpointId}'";
                    }

                    return $dsn;
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        View::composer(['layouts::public', 'layouts.public', '*::public', '*.public', 'partials.homepage.medsos'], PublicLayoutComposer::class);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
