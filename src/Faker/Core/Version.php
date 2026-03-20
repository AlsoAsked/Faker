<?php

declare(strict_types=1);

namespace Faker\Core;

use Faker\Extension;
use Faker\Extension\NumberExtension;
use Faker\Provider\DateTime;

/**
 * @experimental This class is experimental and does not fall under our BC promise
 */
final class Version implements Extension\VersionExtension, Extension\GeneratorAwareExtension
{
    use Extension\GeneratorAwareExtensionTrait;

    /**
     * @var string[]
     */
    private array $semverCommonPreReleaseIdentifiers = ['alpha', 'beta', 'rc'];

    private function numberExtension(): NumberExtension
    {
        return $this->generator->ext(NumberExtension::class);
    }

    /**
     * Represents v2.0.0 of the semantic versioning: https://semver.org/spec/v2.0.0.html
     */
    public function semver(bool $preRelease = false, bool $build = false): string
    {
        $numberExtension = $this->numberExtension();

        return sprintf(
            '%d.%d.%d%s%s',
            $numberExtension->numberBetween(0, 9),
            $numberExtension->numberBetween(0, 99),
            $numberExtension->numberBetween(0, 99),
            $preRelease && $numberExtension->numberBetween(0, 1) === 1 ? '-' . $this->semverPreReleaseIdentifier() : '',
            $build && $numberExtension->numberBetween(0, 1) === 1 ? '+' . $this->semverBuildIdentifier() : '',
        );
    }

    /**
     * Common pre-release identifier
     */
    private function semverPreReleaseIdentifier(): string
    {
        $ident = Extension\Helper::randomElement($this->semverCommonPreReleaseIdentifiers, $this->generator->getRandomizer());

        if ($this->numberExtension()->numberBetween(0, 1) !== 1) {
            return $ident;
        }

        return $ident . '.' . $this->numberExtension()->numberBetween(1, 99);
    }

    /**
     * Common random build identifier
     */
    private function semverBuildIdentifier(): string
    {
        if ($this->numberExtension()->numberBetween(0, 1) === 1) {
            // short git revision syntax: https://git-scm.com/book/en/v2/Git-Tools-Revision-Selection
            return substr(sha1(Extension\Helper::lexify('??????', $this->generator->getRandomizer())), 0, 7);
        }

        // date syntax
        return $this->generator->ext(Extension\DateTimeExtension::class)->date('YmdHis');
    }
}
