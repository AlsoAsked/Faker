<?php

declare(strict_types=1);

namespace Faker\Core;

use Faker\Calculator;
use Faker\Extension;
use Faker\Extension\NumberExtension;

/**
 * @experimental This class is experimental and does not fall under our BC promise
 */
final class Barcode implements Extension\BarcodeExtension, Extension\GeneratorAwareExtension
{
    use Extension\GeneratorAwareExtensionTrait;

    private function ean(int $length = 13): string
    {
        $code = Extension\Helper::numerify(str_repeat('#', $length - 1), $this->generator->getRandomizer());

        return sprintf('%s%s', $code, Calculator\Ean::checksum($code));
    }

    public function ean13(): string
    {
        return $this->ean();
    }

    public function ean8(): string
    {
        return $this->ean(8);
    }

    public function isbn10(): string
    {
        $code = Extension\Helper::numerify(str_repeat('#', 9), $this->generator->getRandomizer());

        return sprintf('%s%s', $code, Calculator\Isbn::checksum($code));
    }

    public function isbn13(): string
    {
        $numberExtension = $this->generator->ext(NumberExtension::class);
        $code = '97' . $numberExtension->numberBetween(8, 9) . Extension\Helper::numerify(str_repeat('#', 9), $this->generator->getRandomizer());

        return sprintf('%s%s', $code, Calculator\Ean::checksum($code));
    }
}
