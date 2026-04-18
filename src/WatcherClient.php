<?php

namespace Matelabdev\WatcherClient;

class WatcherClient
{
    public function ping(): void
    {
        WatcherHeartbeatJob::dispatchSync();
    }
}