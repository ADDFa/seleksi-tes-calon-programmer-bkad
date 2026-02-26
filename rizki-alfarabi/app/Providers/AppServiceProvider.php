<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Laporan;
use App\Policies\LaporanPolicy;
use App\Models\KategoriLaporan;
use App\Policies\KategoriPolicy;
use App\Models\Tanggapan;
use App\Policies\TanggapanPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Laporan::class => LaporanPolicy::class,
        KategoriLaporan::class => KategoriPolicy::class,
        Tanggapan::class => TanggapanPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates untuk role
        Gate::define('admin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('petugas', function (User $user) {
            return $user->role === 'petugas';
        });

        Gate::define('admin-or-petugas', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        // Gate untuk akses menu berdasarkan role
        Gate::define('access-dashboard', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        Gate::define('access-rekap', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        Gate::define('manage-kategori', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-laporan', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('give-tanggapan', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });
    }
}
