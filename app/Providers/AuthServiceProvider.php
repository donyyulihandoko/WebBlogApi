<?php

namespace App\Providers;

use App\Repositories\AuthRepository;
use App\Repositories\Impl\AuthRepositoryImpl;
use App\Services\AuthService;
use App\Services\Impl\AuthServiceImpl;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use Override;

class AuthServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(AuthService::class, AuthServiceImpl::class);
        $this->app->singleton(AuthRepository::class, AuthRepositoryImpl::class);
    }

    #[Override]
    public function provides(): array
    {
        return [
            AuthService::class,
            AuthRepository::class
        ];
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
