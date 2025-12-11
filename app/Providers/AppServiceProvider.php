<?php

namespace App\Providers;

use App\Models\ApiToken;
use App\Models\User;
use App\Repositories\ApiTokenRepository;
use App\Repositories\Interface\IApiTokenRepository;
use App\Repositories\Interface\ITaskRepository;
use App\Repositories\Interface\IUserRepository;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use App\Services\Interface\IMediaService;
use App\Services\Interface\ITaskService;
use App\Services\Interface\ITokenService;
use App\Services\MediaService;
use App\Services\TaskService;
use App\Services\TokenService;
use App\Utils\ApiResponse;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepository::class, function () {
            return new UserRepository(new User());
        });

        $this->app->bind(ApiTokenRepository::class, function () {
            return new ApiTokenRepository(new ApiToken());
        });

        $this->app->singleton('api.response', function () {
            return new ApiResponse();
        });

        $this->app->singleton(ITokenService::class, TokenService::class);
        $this->app->singleton(IMediaService::class, MediaService::class);
        $this->app->singleton(ITaskService::class, TaskService::class);

        $this->app->singleton(IApiTokenRepository::class, ApiTokenRepository::class);
        $this->app->singleton(ITaskRepository::class, TaskRepository::class);
        $this->app->singleton(IUserRepository::class, UserRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
