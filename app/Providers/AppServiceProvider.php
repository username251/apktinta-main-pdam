<?php

namespace App\Providers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Badge lonceng notifikasi di topbar dipakai di semua halaman,
        // jadi hitung jumlah belum-dibaca-nya di sini sekali saja.
        View::composer('partials.topbar', function ($view) {
            $view->with('notifUnreadCount', auth()->check() ? Notifikasi::belumDibaca()->count() : 0);
        });
    }
}