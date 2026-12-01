<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class LiveDatabaseConfigTest extends TestCase
{
    private const VARIABLES = ['DB_SERVER', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'];

    /** @var array<string, string|false> */
    private array $original = [];

    protected function setUp(): void
    {
        foreach (self::VARIABLES as $name) {
            $this->original[$name] = getenv($name);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->original as $name => $value) {
            if ($value === false) {
                putenv($name);
            } else {
                putenv($name . '=' . $value);
            }
        }
    }

    public function testReadsConnectionDetailsFromEnvironment(): void
    {
        putenv('DB_SERVER=db');
        putenv('DB_DATABASE=concrete');
        putenv('DB_USERNAME=concrete_user');
        putenv('DB_PASSWORD=secret');

        $config = $this->loadConfig();
        $connection = $config['connections'][$config['default-connection']];

        $this->assertSame('concrete', $config['default-connection']);
        $this->assertSame('db', $connection['server']);
        $this->assertSame('concrete', $connection['database']);
        $this->assertSame('concrete_user', $connection['username']);
        $this->assertSame('secret', $connection['password']);
        $this->assertSame('utf8mb4', $connection['character_set']);
    }

    public function testFallsBackToEmptyCredentialsWhenUnset(): void
    {
        foreach (self::VARIABLES as $name) {
            putenv($name);
        }

        $connection = $this->loadConfig()['connections']['concrete'];

        $this->assertSame('localhost', $connection['server']);
        $this->assertSame('', $connection['database']);
        $this->assertSame('', $connection['username']);
        $this->assertSame('', $connection['password']);
    }

    /**
     * @return array<string, mixed>
     */
    private function loadConfig(): array
    {
        $config = require dirname(__DIR__, 2) . '/application/config/live.database.php';
        $this->assertIsArray($config);

        return $config;
    }
}
