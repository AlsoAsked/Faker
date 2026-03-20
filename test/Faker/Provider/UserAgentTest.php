<?php

namespace Faker\Test\Provider;

use Faker\Provider\Miscellaneous;
use Faker\Provider\UserAgent;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class UserAgentTest extends TestCase
{
    public function testAllAgents(): void
    {
        $agent = new UserAgent($this->faker);
        $reflection = new \ReflectionClass($agent);
        $agents = $reflection->getProperty('userAgents');
        $agents->setAccessible(true);

        foreach ($agents->getValue() as $method) {
            self::assertNotNull($this->faker->$method());
        }
    }

    public function testRandomUserAgent(): void
    {
        self::assertNotNull($this->faker->userAgent());
    }

    public function testFirefoxUserAgent(): void
    {
        self::assertStringContainsString(' Firefox/', $this->faker->firefox());
    }

    public function testSafariUserAgent(): void
    {
        self::assertStringContainsString('Safari/', $this->faker->safari());
    }

    public function testInternetExplorerUserAgent(): void
    {
        self::assertStringStartsWith('Mozilla/5.0 (compatible; MSIE ', $this->faker->internetExplorer());
    }

    public function testOperaUserAgent(): void
    {
        self::assertStringStartsWith('Opera/', $this->faker->opera());
    }

    public function testChromeUserAgent(): void
    {
        self::assertStringContainsString('(KHTML, like Gecko) Chrome/', $this->faker->chrome());
    }

    public function testMSEdgeUserAgent(): void
    {
        self::assertStringContainsString('Edg', $this->faker->msedge());
    }

    protected function getProviders(): iterable
    {
        yield new Miscellaneous($this->faker);
        yield new UserAgent($this->faker);
    }
}
