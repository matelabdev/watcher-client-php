<?php

namespace Matelabdev\WatcherClient\Tests;

use Illuminate\Support\Facades\Http;
use Matelabdev\WatcherClient\WatcherHeartbeatJob;

class WatcherHeartbeatJobTest extends TestCase
{
    public function test_job_posts_heartbeat_to_master(): void
    {
        Http::fake([
            'http://watcher.test/api/heartbeat' => Http::response(['ok' => true], 200),
        ]);

        (new WatcherHeartbeatJob())->handle();

        Http::assertSent(function ($request) {
            return $request->url() === 'http://watcher.test/api/heartbeat'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer prj_testtoken')
                && $request['monitor_key'] === 'test-app'
                && $request['status'] === 'online';
        });
    }

    public function test_job_does_not_throw_on_failure(): void
    {
        Http::fake([
            'http://watcher.test/api/heartbeat' => Http::response([], 500),
        ]);

        (new WatcherHeartbeatJob())->handle();

        $this->assertTrue(true);
    }

    public function test_job_does_not_throw_on_connection_error(): void
    {
        Http::fake([
            'http://watcher.test/api/heartbeat' => fn() => throw new \Illuminate\Http\Client\ConnectionException('timeout'),
        ]);

        (new WatcherHeartbeatJob())->handle();

        $this->assertTrue(true);
    }
}