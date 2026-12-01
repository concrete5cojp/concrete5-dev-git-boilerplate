<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class ConcreteConfigTest extends TestCase
{
    public function testCoreUpdatesAreManagedByComposer(): void
    {
        $config = require dirname(__DIR__, 2) . '/application/config/concrete.php';

        $this->assertIsArray($config);
        $this->assertTrue($config['updates']['skip_core']);
    }
}
