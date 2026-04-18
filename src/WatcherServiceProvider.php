<?php

namespace Matelabdev\WatcherClient;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class WatcherServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/watcher.php',
            'watcher'
        );

        $this->app->singleton('watcher', fn() => new WatcherClient());
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/watcher.php' => config_path('watcher.php'),
            ], 'config');
        }

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->job(new WatcherHeartbeatJob())
                ->everyThirtySeconds()
                ->onOneServer()
                ->withoutOverlapping();
        });
    }
}