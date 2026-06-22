<?php

namespace App\Providers;

use Illuminate\Database\Connectors\PostgresConnector;
use Illuminate\Support\ServiceProvider;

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
                    $host = $config['host'] ?? null;

                    if (
                        is_string($host)
                        && str_ends_with($host, '.neon.tech')
                        && ! str_contains($host, '-pooler.')
                    ) {
                        $endpoint = explode('.', $host, 2)[0];
                        $dsn .= ";options='endpoint={$endpoint}'";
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
        //
    }
}
