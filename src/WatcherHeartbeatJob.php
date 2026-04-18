<?php

namespace Matelabdev\WatcherClient;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class WatcherHeartbeatJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 10;

    public function handle(): void
    {
        $url   = rtrim(config('watcher.master_url'), '/') . '/api/heartbeat';
        $token = config('watcher.project_token');
        $key   = config('watcher.monitor_key');

        if (empty($url) || empty($token) || empty($key)) {
            return;
        }

        try {
            Http::withToken($token)
                ->timeout(10)
                ->post($url, [
                    'monitor_key' => $key,
                    'status'      => 'online',
                ]);
        } catch (\Throwable) {
            // fire-and-forget: heartbeat başarısız olursa uygulama etkilenmez
        }
    }
}