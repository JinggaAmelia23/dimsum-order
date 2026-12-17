<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // @rupiah($angka) -> Rp15.000
        Blade::directive('rupiah', fn ($expr) => "<?php echo 'Rp' . number_format((int) ($expr), 0, ',', '.'); ?>");

        Paginator::defaultSimpleView('pagination::simple-default');
        Paginator::defaultView('pagination::default');
    }
}
