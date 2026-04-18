<?php

namespace Matelabdev\WatcherClient\Tests;

class WatcherServiceProviderTest extends TestCase
{
    public function test_config_is_merged(): void
    {
        $this->assertSame('http://watcher.test', config('watcher.master_url'));
        $this->assertSame('prj_testtoken', config('watcher.project_token'));
        $this->assertSame('test-app', config('watcher.monitor_key'));
    }

    public function test_config_is_publishable(): void
    {
        $paths = \Illuminate\Support\ServiceProvider::pathsToPublish(
            \Matelabdev\WatcherClient\WatcherServiceProvider::class,
            'config'
        );

        $this->assertNotEmpty($paths);
        $this->assertStringContainsString('watcher.php', array_values($paths)[0]);
    }
}