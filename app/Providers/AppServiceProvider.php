<?php

namespace App\Providers;

use App\Models\ReservasiLab;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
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
        View::composer(['partials.topbar', 'partials.sidebar'], function ($view) {
            $pendingReservasis = collect();
            $pendingReservasiCount = 0;

            if (Auth::guard('web')->check() && Schema::hasTable('reservasi_labs')) {
                $pendingReservasiCount = ReservasiLab::where('status', 'menunggu')->count();
                $pendingReservasis = ReservasiLab::with(['guru', 'siswa'])
                    ->where('status', 'menunggu')
                    ->latest()
                    ->take(5)
                    ->get();
            }

            $view->with([
                'pendingReservasiCount' => $pendingReservasiCount,
                'pendingReservasis' => $pendingReservasis,
            ]);
        });
    }
}
