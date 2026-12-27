<?php

namespace StatamicCap\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use StatamicCap\Tags\Cap;
use StatamicCap\Tests\TestCase;

class TagCapIsolateTest extends TestCase
{
    private function scripts(): string
    {
        $tag = new Cap();
        // Évite de construire l'objet Parameters, qui requiert un Context.
        $tag->params = new class {
            public function get(string $key, mixed $default = null): mixed
            {
                return $default;
            }
        };

        return $tag->scripts();
    }

    #[Test]
    public function scripts_tag_isolates_instrumentation_by_default(): void
    {
        $this->assertStringContainsString('window.CAP_ISOLATE=true', $this->scripts());
    }

    #[Test]
    public function scripts_tag_isolation_can_be_disabled(): void
    {
        config()->set('cap.isolate', false);

        $this->assertStringContainsString('window.CAP_ISOLATE=false', $this->scripts());
    }
}
