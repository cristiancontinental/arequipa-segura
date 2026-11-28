<?php

namespace App\Providers;

use App\Repositories\Contracts\ContactoEmergenciaRepositoryInterface;
use App\Repositories\Contracts\EvidenciaRepositoryInterface;
use App\Repositories\Contracts\IncidenteRepositoryInterface;
use App\Repositories\Contracts\ModeracionRepositoryInterface;
use App\Repositories\EloquentContactoEmergenciaRepository;
use App\Repositories\EloquentEvidenciaRepository;
use App\Repositories\EloquentIncidenteRepository;
use App\Repositories\EloquentModeracionRepository;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(IncidenteRepositoryInterface::class, EloquentIncidenteRepository::class);
        $this->app->bind(EvidenciaRepositoryInterface::class, EloquentEvidenciaRepository::class);
        $this->app->bind(ModeracionRepositoryInterface::class, EloquentModeracionRepository::class);
        $this->app->bind(ContactoEmergenciaRepositoryInterface::class, EloquentContactoEmergenciaRepository::class);
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');

            try {
                if (Schema::hasTable('incidentes') && ! Schema::hasColumn('incidentes', 'provincia')) {
                    Artisan::call('migrate', ['--force' => true]);
                }
            } catch (Throwable) {
            }
        }
    }
}
