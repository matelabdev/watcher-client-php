<?php

namespace Matelabdev\WatcherClient\Tests;

use Matelabdev\WatcherClient\WatcherServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [WatcherServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('watcher.master_url', 'http://watcher.test');
        $app['config']->set('watcher.project_token', 'prj_testtoken');
        $app['config']->set('watcher.monitor_key', 'test-app');
    }
}