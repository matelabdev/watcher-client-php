<?php

namespace Matelabdev\WatcherClient\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static void ping()
 */
class Watcher extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'watcher';
    }
}