<?php

namespace App\Providers;

use App\Repositories\Impl\TagRepositoryImpl;
use App\Repositories\TagRepository;
use App\Services\Impl\TagServiceImpl;
use App\Services\TagService;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use Override;

class TagServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(TagService::class, TagServiceImpl::class);
        $this->app->singleton(TagRepository::class, TagRepositoryImpl::class);
    }

    #[Override]
    public function provides(): array
    {
        return [
            TagService::class, 
            TagRepository::class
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
