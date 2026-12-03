<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\EloquentMenuRepository;
use App\Repositories\Contracts\PesananRepositoryInterface;
use App\Repositories\EloquentPesananRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            MenuRepositoryInterface::class,
            EloquentMenuRepository::class
        );

        $this->app->bind(
            PesananRepositoryInterface::class,
            EloquentPesananRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}