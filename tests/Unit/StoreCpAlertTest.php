<?php

namespace StatamicCap\Tests\Unit;

use Illuminate\Support\Facades\Cache;
use LaravelCap\Events\CapMisconfigured;
use LaravelCap\Events\CapServerUnreachable;
use PHPUnit\Framework\Attributes\Test;
use StatamicCap\Http\Controllers\SettingsController;
use StatamicCap\Listeners\StoreCpAlert;
use StatamicCap\Tests\TestCase;

class StoreCpAlertTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    #[Test]
    public function it_stores_unreachable_status_in_cache(): void
    {
        $event = new CapServerUnreachable(
            endpoint: 'https://cap.test/site-key/siteverify',
            failOpen: false,
            exceptionMessage: 'Connection refused',
            occurredAt: new \DateTimeImmutable('2026-10-30T12:00:00+00:00'),
        );

        (new StoreCpAlert)->handleServerUnreachable($event);

        $status = Cache::get('statamic_cap_server_status');

        $this->assertNotNull($status);
        $this->assertSame('unreachable', $status['type']);
        $this->assertSame('https://cap.test/site-key/siteverify', $status['endpoint']);
        $this->assertFalse($status['fail_open']);
        $this->assertSame('Connection refused', $status['message']);
        $this->assertStringContainsString('2026-10-30', $status['at']);
    }

    #[Test]
    public function it_stores_unreachable_with_fail_open_true(): void
    {
        $event = new CapServerUnreachable(
            endpoint: 'https://cap.test/site-key/siteverify',
            failOpen: true,
            exceptionMessage: 'Timeout',
            occurredAt: new \DateTimeImmutable(),
        );

        (new StoreCpAlert)->handleServerUnreachable($event);

        $this->assertTrue(Cache::get('statamic_cap_server_status')['fail_open']);
    }

    #[Test]
    public function it_stores_misconfigured_status_in_cache(): void
    {
        $event = new CapMisconfigured(
            endpoint: 'https://cap.test/site-key/siteverify',
            statusCode: 401,
        );

        (new StoreCpAlert)->handleMisconfigured($event);

        $status = Cache::get('statamic_cap_server_status');

        $this->assertNotNull($status);
        $this->assertSame('misconfigured', $status['type']);
        $this->assertSame(401, $status['status_code']);
    }

    #[Test]
    public function it_does_not_store_secret_in_cache(): void
    {
        $event = new CapServerUnreachable(
            endpoint: 'https://cap.test/site-key/siteverify',
            failOpen: false,
            exceptionMessage: 'error',
            occurredAt: new \DateTimeImmutable(),
        );

        (new StoreCpAlert)->handleServerUnreachable($event);

        $serialized = json_encode(Cache::get('statamic_cap_server_status'));
        $this->assertStringNotContainsString('secret', $serialized);
    }

    #[Test]
    public function it_overwrites_previous_status_with_latest(): void
    {
        $unreachable = new CapServerUnreachable(
            endpoint: 'https://cap.test/site-key/siteverify',
            failOpen: false,
            exceptionMessage: 'First error',
            occurredAt: new \DateTimeImmutable(),
        );
        (new StoreCpAlert)->handleServerUnreachable($unreachable);

        $misconfigured = new CapMisconfigured(
            endpoint: 'https://cap.test/site-key/siteverify',
            statusCode: 403,
        );
        (new StoreCpAlert)->handleMisconfigured($misconfigured);

        $this->assertSame('misconfigured', Cache::get('statamic_cap_server_status')['type']);
    }

    #[Test]
    public function settings_controller_passes_alert_to_view(): void
    {
        Cache::put('statamic_cap_server_status', [
            'type'      => 'unreachable',
            'endpoint'  => 'https://cap.test/site-key/siteverify',
            'fail_open' => false,
            'message'   => 'Connection refused',
            'at'        => now()->toIso8601String(),
        ]);

        $view = (new SettingsController)->edit();
        $data = $view->getData();

        $this->assertArrayHasKey('alert', $data);
        $this->assertNotNull($data['alert']);
        $this->assertSame('unreachable', $data['alert']['type']);
    }

    #[Test]
    public function settings_controller_passes_null_alert_when_no_error(): void
    {
        Cache::forget('statamic_cap_server_status');

        $view = (new SettingsController)->edit();
        $data = $view->getData();

        $this->assertArrayHasKey('alert', $data);
        $this->assertNull($data['alert']);
    }
}
