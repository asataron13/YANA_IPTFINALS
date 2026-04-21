<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\GatePass;
use App\Models\Reservation;
use App\Models\User;
use App\Observers\ReservationObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Reservation::observe(ReservationObserver::class);

        Gate::define('manage-users', fn (User $user) => $user->isAdmin());
        Gate::define('manage-facilities', fn (User $user) => $user->isAdmin());
        Gate::define('view-reports', fn (User $user) => $user->isAdmin());
        Gate::define('manage-settings', fn (User $user) => $user->isAdmin());

        Gate::define('review-reservations', fn (User $user) => $user->isAdmin() || $user->isStaff());
        Gate::define('generate-gate-pass', fn (User $user) => $user->isAdmin() || $user->isStaff());
        Gate::define('verify-gate-pass', fn (User $user) => $user->isAdmin() || $user->isStaff());

        Gate::define('create-reservation', fn (User $user) => $user->isResident());
        Gate::define('upload-attachments', fn (User $user) => $user->isResident());

        Gate::define('view-reservation', function (User $user, Reservation $reservation) {
            return $user->isAdmin() || $user->isStaff() || $reservation->user_id === $user->id;
        });

        Gate::define('download-gate-pass', function (User $user, GatePass $gatePass) {
            return $user->isAdmin() || $user->isStaff() || $gatePass->reservation->user_id === $user->id;
        });

        Gate::define('view-facility', fn (User $user, Facility $facility) => true);
    }
}
