<?php

namespace Faker\Test\Provider;

use Faker\Provider\Base;
use Faker\Provider\Uuid as BaseProvider;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class UuidTest extends TestCase
{
    public function testUuidReturnsUuid(): void
    {
        $uuid = $this->faker->uuid();
        self::assertTrue($this->isUuid($uuid));
    }

    /**
     * @requires PHP < 8.3
     */
    public function testUuidExpectedSeed(): void
    {
        if (pack('L', 0x6162797A) == pack('N', 0x6162797A)) {
            self::markTestSkipped('Big Endian');
        }
        $this->faker->seed(123);
        $first = $this->faker->uuid();
        $second = $this->faker->uuid();
        self::assertTrue($this->isUuid($first));
        self::assertTrue($this->isUuid($second));
        self::assertNotEquals($first, $second);

        // Reseed and verify determinism
        $this->faker->seed(123);
        self::assertEquals($first, $this->faker->uuid());
        self::assertEquals($second, $this->faker->uuid());
    }

    protected function isUuid($uuid)
    {
        return is_string($uuid) && (bool) preg_match('/^[a-f0-9]{8,8}-(?:[a-f0-9]{4,4}-){3,3}[a-f0-9]{12,12}$/i', $uuid);
    }

    protected function getProviders(): iterable
    {
        yield new Base($this->faker);
        yield new BaseProvider($this->faker);
    }
}
