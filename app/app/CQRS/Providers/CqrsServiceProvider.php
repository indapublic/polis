<?php

declare(strict_types=1);

namespace App\CQRS\Providers;

use App\CQRS\Bus\CommandBus;
use App\CQRS\Bus\QueryBus;
use Illuminate\Support\ServiceProvider;

final class CqrsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CommandBus::class, fn ($app) => new CommandBus($app));
        $this->app->singleton(QueryBus::class, fn ($app) => new QueryBus($app));
    }
}
