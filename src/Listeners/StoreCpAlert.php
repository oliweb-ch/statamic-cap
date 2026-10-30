<?php

namespace StatamicCap\Listeners;

use Illuminate\Support\Facades\Cache;
use LaravelCap\Events\CapMisconfigured;
use LaravelCap\Events\CapServerUnreachable;

class StoreCpAlert
{
    public function handleServerUnreachable(CapServerUnreachable $event): void
    {
        $hours = (int) config('statamic-cap.alert_cache_hours', 24);

        Cache::put('statamic_cap_server_status', [
            'type'      => 'unreachable',
            'endpoint'  => $event->endpoint,
            'fail_open' => $event->failOpen,
            'message'   => $event->exceptionMessage,
            'at'        => $event->occurredAt->format(\DateTimeInterface::ATOM),
        ], now()->addHours($hours));
    }

    public function handleMisconfigured(CapMisconfigured $event): void
    {
        $hours = (int) config('statamic-cap.alert_cache_hours', 24);

        Cache::put('statamic_cap_server_status', [
            'type'        => 'misconfigured',
            'endpoint'    => $event->endpoint,
            'fail_open'   => false,
            'status_code' => $event->statusCode,
            'at'          => now()->format(\DateTimeInterface::ATOM),
        ], now()->addHours($hours));
    }
}
