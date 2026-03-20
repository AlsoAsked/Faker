<?php

namespace Faker\Test\Provider;

use Faker\Provider\Base;
use Faker\Provider\Miscellaneous;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class MiscellaneousTest extends TestCase
{
    public function testBoolean(): void
    {
        self::assertContains($this->faker->boolean(), [true, false]);
    }

    public function testMd5(): void
    {
        self::assertMatchesRegularExpression('/^[a-z0-9]{32}$/', $this->faker->md5());
    }

    public function testSha1(): void
    {
        self::assertMatchesRegularExpression('/^[a-z0-9]{40}$/', $this->faker->sha1());
    }

    public function testSha256(): void
    {
        self::assertMatchesRegularExpression('/^[a-z0-9]{64}$/', $this->faker->sha256());
    }

    public function testLocale(): void
    {
        self::assertMatchesRegularExpression('/^[a-z]{2,3}_[A-Z]{2}$/', $this->faker->locale());
    }

    public function testCountryCode(): void
    {
        self::assertMatchesRegularExpression('/^[A-Z]{2}$/', $this->faker->countryCode());
    }

    public function testCountryISOAlpha3(): void
    {
        self::assertMatchesRegularExpression('/^[A-Z]{3}$/', $this->faker->countryISOAlpha3());
    }

    public function testLanguage(): void
    {
        self::assertMatchesRegularExpression('/^[a-z]{2}$/', $this->faker->languageCode());
    }

    public function testCurrencyCode(): void
    {
        self::assertMatchesRegularExpression('/^[A-Z]{3}$/', $this->faker->currencyCode());
    }

    public function testEmoji(): void
    {
        self::assertMatchesRegularExpression('/^[\x{1F600}-\x{1F637}]$/u', $this->faker->emoji());
    }

    protected function getProviders(): iterable
    {
        yield new Base($this->faker);

        yield new Miscellaneous($this->faker);
    }
}
