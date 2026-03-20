<?php

namespace Faker\Test\Core;

use Faker\Extension\UuidExtension;
use Faker\Test\TestCase;

final class UuidTest extends TestCase
{
    public function testUuidReturnsUuid(): void
    {
        $uuid = $this->faker->ext(UuidExtension::class)->uuid3();
        self::assertTrue($this->isUuid($uuid));
    }

    public function testUuidExpectedSeed(): void
    {
        if (pack('L', 0x6162797A) == pack('N', 0x6162797A)) {
            self::markTestSkipped('Big Endian');
        }
        $this->faker->seed(123);
        $uuid = $this->faker->ext(UuidExtension::class);
        $first = $uuid->uuid3();
        $second = $uuid->uuid3();
        self::assertTrue($this->isUuid($first));
        self::assertTrue($this->isUuid($second));
        self::assertNotEquals($first, $second);

        // Reseed and verify determinism
        $this->faker->seed(123);
        $uuid2 = $this->faker->ext(UuidExtension::class);
        self::assertEquals($first, $uuid2->uuid3());
        self::assertEquals($second, $uuid2->uuid3());
    }

    protected function isUuid(string $uuid)
    {
        return is_string($uuid) && (bool) preg_match(
            '/^[a-f0-9]{8,8}-(?:[a-f0-9]{4,4}-){3,3}[a-f0-9]{12,12}$/i',
            $uuid,
        );
    }
}
