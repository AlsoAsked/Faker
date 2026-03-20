<?php

declare(strict_types=1);

namespace Faker\Test\Core;

use Faker\Extension\ColorExtension;
use Faker\Test\TestCase;

final class ColorTest extends TestCase
{
    private function color(): ColorExtension
    {
        return $this->faker->ext(ColorExtension::class);
    }

    public function testHexColor(): void
    {
        self::assertMatchesRegularExpression('/^#[a-f0-9]{6}$/i', $this->color()->hexColor());
    }

    public function testSafeHexColor(): void
    {
        self::assertMatchesRegularExpression('/^#[a-f0-9]{6}$/i', $this->color()->safeHexColor());
    }

    public function testRgbColorAsArray(): void
    {
        self::assertCount(3, $this->color()->rgbColorAsArray());
    }

    public function testRgbColor(): void
    {
        $regexp = '([01]?[0-9]?[0-9]|2[0-4][0-9]|25[0-5])';
        self::assertMatchesRegularExpression('/^' . $regexp . ',' . $regexp . ',' . $regexp . '$/i', $this->color()->rgbColor());
    }

    public function testRgbCssColor(): void
    {
        $regexp = '([01]?[0-9]?[0-9]|2[0-4][0-9]|25[0-5])';
        self::assertMatchesRegularExpression('/^rgb\(' . $regexp . ',' . $regexp . ',' . $regexp . '\)$/i', $this->color()->rgbCssColor());
    }

    public function testRgbaCssColor(): void
    {
        $regexp = '([01]?[0-9]?[0-9]|2[0-4][0-9]|25[0-5])';
        $regexpAlpha = '([01]?(\.\d+)?)';
        self::assertMatchesRegularExpression('/^rgba\(' . $regexp . ',' . $regexp . ',' . $regexp . ',' . $regexpAlpha . '\)$/i', $this->color()->rgbaCssColor());
    }

    public function testSafeColorName(): void
    {
        self::assertMatchesRegularExpression('/^[\w]+$/', $this->color()->safeColorName());
    }

    public function testColorName(): void
    {
        self::assertMatchesRegularExpression('/^[\w]+$/', $this->color()->colorName());
    }

    public function testHslColor(): void
    {
        $regexp360 = '(?:36[0]|3[0-5][0-9]|[12][0-9][0-9]|[1-9]?[0-9])';
        $regexp100 = '(?:100|[1-9]?[0-9])';
        self::assertMatchesRegularExpression('/^' . $regexp360 . ',' . $regexp100 . ',' . $regexp100 . '$/', $this->color()->hslColor());
    }

    public function testHslColorArray(): void
    {
        self::assertCount(3, $this->color()->hslColorAsArray());
    }
}
