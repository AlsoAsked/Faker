<?php

namespace Faker\Test\Provider;

use Faker\Provider\Base as BaseProvider;
use Faker\Test\Fixture;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class BaseTest extends TestCase
{
    public function testRandomDigitReturnsInteger(): void
    {
        self::assertIsInt($this->faker->randomDigit());
    }

    public function testRandomDigitReturnsDigit(): void
    {
        self::assertGreaterThanOrEqual(0, $this->faker->randomDigit());
        self::assertLessThan(10, $this->faker->randomDigit());
    }

    public function testRandomDigitNotNullReturnsNotNullDigit(): void
    {
        self::assertGreaterThan(0, $this->faker->randomDigitNotNull());
        self::assertLessThan(10, $this->faker->randomDigitNotNull());
    }

    public function testRandomDigitNotReturnsValidDigit(): void
    {
        for ($i = 0; $i <= 9; ++$i) {
            self::assertGreaterThanOrEqual(0, $this->faker->randomDigitNot($i));
            self::assertLessThan(10, $this->faker->randomDigitNot($i));
            self::assertNotSame($this->faker->randomDigitNot($i), $i);
        }
    }

    public function testRandomNumberReturnsInteger(): void
    {
        self::assertIsInt($this->faker->randomNumber());
        self::assertIsInt($this->faker->randomNumber(5, false));
    }

    public function testRandomNumberReturnsDigit(): void
    {
        self::assertGreaterThanOrEqual(0, $this->faker->randomNumber(3));
        self::assertLessThan(1000, $this->faker->randomNumber(3));
    }

    public function testRandomNumberAcceptsStrictParamToEnforceNumberSize(): void
    {
        self::assertEquals(5, strlen((string) $this->faker->randomNumber(5, true)));
    }

    public function testNumberBetween(): void
    {
        $min = 5;
        $max = 6;

        self::assertGreaterThanOrEqual($min, $this->faker->numberBetween($min, $max));
        self::assertGreaterThanOrEqual($this->faker->numberBetween($min, $max), $max);
    }

    public function testNumberBetweenAcceptsZeroAsMax(): void
    {
        self::assertEquals(0, $this->faker->numberBetween(0, 0));
    }

    public function testRandomFloat(): void
    {
        $min = 4;
        $max = 10;
        $nbMaxDecimals = 8;

        $result = $this->faker->randomFloat($nbMaxDecimals, $min, $max);

        $parts = explode('.', $result);

        self::assertIsFloat($result);
        self::assertGreaterThanOrEqual($min, $result);
        self::assertLessThanOrEqual($max, $result);
        self::assertLessThanOrEqual($nbMaxDecimals, strlen($parts[1]));
    }

    public function testRandomLetterReturnsString(): void
    {
        self::assertIsString($this->faker->randomLetter());
    }

    public function testRandomLetterReturnsSingleLetter(): void
    {
        self::assertEquals(1, strlen($this->faker->randomLetter()));
    }

    public function testRandomLetterReturnsLowercaseLetter(): void
    {
        $lowercaseLetters = 'abcdefghijklmnopqrstuvwxyz';
        self::assertNotFalse(strpos($lowercaseLetters, $this->faker->randomLetter()));
    }

    public function testRandomAsciiReturnsString(): void
    {
        self::assertIsString($this->faker->randomAscii());
    }

    public function testRandomAsciiReturnsSingleCharacter(): void
    {
        self::assertEquals(1, strlen($this->faker->randomAscii()));
    }

    public function testRandomAsciiReturnsAsciiCharacter(): void
    {
        $lowercaseLetters = '!"#$%&\'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[\]^_`abcdefghijklmnopqrstuvwxyz{|}~';
        self::assertNotFalse(strpos($lowercaseLetters, $this->faker->randomAscii()));
    }

    public function testRandomElementReturnsNullWhenArrayEmpty(): void
    {
        self::assertNull($this->faker->randomElement([]));
    }

    public function testRandomElementReturnsNullWhenCollectionEmpty(): void
    {
        self::assertNull($this->faker->randomElement(new Collection([])));
    }

    public function testRandomElementReturnsElementFromArray(): void
    {
        $elements = ['23', 'e', 32, '#'];
        self::assertContains($this->faker->randomElement($elements), $elements);
    }

    public function testRandomElementReturnsElementFromAssociativeArray(): void
    {
        $elements = ['tata' => '23', 'toto' => 'e', 'tutu' => 32, 'titi' => '#'];
        self::assertContains($this->faker->randomElement($elements), $elements);
    }

    public function testRandomElementReturnsElementFromCollection(): void
    {
        $collection = new Collection(['one', 'two', 'three']);
        self::assertContains($this->faker->randomElement($collection), $collection);
    }

    public function testShuffleReturnsStringWhenPassedAStringArgument(): void
    {
        self::assertIsString($this->faker->shuffle('foo'));
    }

    public function testShuffleReturnsArrayWhenPassedAnArrayArgument(): void
    {
        self::assertIsArray($this->faker->shuffle([1, 2, 3]));
    }

    public function testShuffleThrowsExceptionWhenPassedAnInvalidArgument(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->faker->shuffle(false);
    }

    public function testShuffleArraySupportsEmptyArrays(): void
    {
        self::assertEquals([], $this->faker->shuffleArray([]));
    }

    public function testShuffleArrayReturnsAnArrayOfTheSameSize(): void
    {
        $array = [1, 2, 3, 4, 5];
        self::assertSameSize($array, $this->faker->shuffleArray($array));
    }

    public function testShuffleArrayReturnsAnArrayWithSameElements(): void
    {
        $array = [2, 4, 6, 8, 10];
        $shuffleArray = $this->faker->shuffleArray($array);
        self::assertContains(2, $shuffleArray);
        self::assertContains(4, $shuffleArray);
        self::assertContains(6, $shuffleArray);
        self::assertContains(8, $shuffleArray);
        self::assertContains(10, $shuffleArray);
    }

    public function testShuffleArrayReturnsADifferentArrayThanTheOriginal(): void
    {
        $arr = [1, 2, 3, 4, 5];
        $shuffledArray = $this->faker->shuffleArray($arr);
        self::assertNotEquals($arr, $shuffledArray);
    }

    public function testShuffleArrayLeavesTheOriginalArrayUntouched(): void
    {
        $arr = [1, 2, 3, 4, 5];
        $this->faker->shuffleArray($arr);
        self::assertEquals($arr, [1, 2, 3, 4, 5]);
    }

    public function testShuffleStringSupportsEmptyStrings(): void
    {
        self::assertEquals('', $this->faker->shuffleString(''));
    }

    public function testShuffleStringReturnsAnStringOfTheSameSize(): void
    {
        $string = 'abcdef';
        self::assertEquals(strlen($string), strlen($this->faker->shuffleString($string)));
    }

    public function testShuffleStringReturnsAnStringWithSameElements(): void
    {
        $string = 'acegi';
        $shuffleString = $this->faker->shuffleString($string);
        self::assertStringContainsString('a', $shuffleString);
        self::assertStringContainsString('c', $shuffleString);
        self::assertStringContainsString('e', $shuffleString);
        self::assertStringContainsString('g', $shuffleString);
        self::assertStringContainsString('i', $shuffleString);
    }

    public function testShuffleStringReturnsADifferentStringThanTheOriginal(): void
    {
        $string = 'abcdef';
        $shuffledString = $this->faker->shuffleString($string);
        self::assertNotEquals($string, $shuffledString);
    }

    public function testShuffleStringLeavesTheOriginalStringUntouched(): void
    {
        $string = 'abcdef';
        $this->faker->shuffleString($string);
        self::assertEquals($string, 'abcdef');
    }

    public function testNumerifyReturnsSameStringWhenItContainsNoHashSign(): void
    {
        self::assertEquals('fooBar?', $this->faker->numerify('fooBar?'));
    }

    public function testNumerifyReturnsStringWithHashSignsReplacedByDigits(): void
    {
        self::assertMatchesRegularExpression('/foo\dBa\dr/', $this->faker->numerify('foo#Ba#r'));
    }

    public function testNumerifyReturnsStringWithPercentageSignsReplacedByDigits(): void
    {
        self::assertMatchesRegularExpression('/foo\dBa\dr/', $this->faker->numerify('foo%Ba%r'));
    }

    public function testNumerifyReturnsStringWithPercentageSignsReplacedByNotNullDigits(): void
    {
        self::assertNotEquals('0', $this->faker->numerify('%'));
    }

    public function testNumerifyCanGenerateALargeNumberOfDigits(): void
    {
        $largePattern = str_repeat('#', 20); // definitely larger than PHP_INT_MAX on all systems
        self::assertEquals(20, strlen($this->faker->numerify($largePattern)));
    }

    public function testLexifyReturnsSameStringWhenItContainsNoQuestionMark(): void
    {
        self::assertEquals('fooBar#', $this->faker->lexify('fooBar#'));
    }

    public function testLexifyReturnsStringWithQuestionMarksReplacedByLetters(): void
    {
        self::assertMatchesRegularExpression('/foo[a-z]Ba[a-z]r/', $this->faker->lexify('foo?Ba?r'));
    }

    public function testBothifyCombinesNumerifyAndLexify(): void
    {
        self::assertMatchesRegularExpression('/foo[a-z]Ba\dr/', $this->faker->bothify('foo?Ba#r'));
    }

    public function testBothifyAsterisk(): void
    {
        self::assertMatchesRegularExpression('/foo([a-z]|\d)Ba([a-z]|\d)r/', $this->faker->bothify('foo*Ba*r'));
    }

    public function testBothifyUtf(): void
    {
        $utf = 'œ∑´®†¥¨ˆøπ“‘和製╯°□°╯︵ ┻━┻🐵 🙈 ﺚﻣ ﻦﻔﺳ ﺲﻘﻄﺗ ﻮﺑﺎﻠﺘﺣﺪﻳﺩ،, ﺝﺰﻳﺮﺘﻳ ﺏﺎﺴﺘﺧﺩﺎﻣ ﺄﻧ ﺪﻧﻭ. ﺇﺫ ﻪﻧﺍ؟ ﺎﻠﺴﺗﺍﺭ ﻮﺘ';
        self::assertMatchesRegularExpression('/' . $utf . 'foo\dB[a-z]a([a-z]|\d)r/u', $this->faker->bothify($utf . 'foo#B?a*r'));
    }

    public function testAsciifyReturnsSameStringWhenItContainsNoStarSign(): void
    {
        self::assertEquals('fooBar?', $this->faker->asciify('fooBar?'));
    }

    public function testAsciifyReturnsStringWithStarSignsReplacedByAsciiChars(): void
    {
        self::assertMatchesRegularExpression('/foo.Ba.r/', $this->faker->asciify('foo*Ba*r'));
    }

    public function regexifyBasicDataProvider()
    {
        return [
            ['azeQSDF1234', 'azeQSDF1234', 'does not change non regex chars'],
            ['foo(bar){1}', 'foobar', 'replaces regex characters'],
            ['', '', 'supports empty string'],
            ['/^foo(bar){1}$/', 'foobar', 'ignores regex delimiters'],
            ['/[.]/', '.', 'leaves literal dot in braces'],
        ];
    }

    /**
     * @dataProvider regexifyBasicDataProvider
     */
    public function testRegexifyBasicFeatures($input, $output, $message): void
    {
        self::assertEquals($output, $this->faker->regexify($input), $message);
    }

    public function regexifyDataProvider()
    {
        return [
            ['\d', 'numbers'],
            ['\w', 'letters'],
            ['(a|b)', 'alternation'],
            ['[aeiou]', 'basic character class'],
            ['[a-z]', 'character class range'],
            ['[a-z1-9]', 'multiple character class range'],
            ['[a-z\-]{4}', 'character class range with quantifier and escaped character'],
            ['a*b+c?', 'single character quantifiers'],
            ['a{2}', 'brackets quantifiers'],
            ['a{2,3}', 'min-max brackets quantifiers'],
            ['[aeiou]{2,3}', 'brackets quantifiers on basic character class'],
            ['[a-z]{2,3}', 'brackets quantifiers on character class range'],
            ['(a|b){2,3}', 'brackets quantifiers on alternation'],
            ['\.\*\?\+', 'escaped characters'],
            ['[.]', 'literal dot in character class'],
            ['.', 'catch-all dot'],
            ['\\\\', 'escaped backslash'],
            ['[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}', 'complex regex'],
        ];
    }

    /**
     * @dataProvider regexifyDataProvider
     */
    public function testRegexifySupportedRegexSyntax($pattern, $message): void
    {
        self::assertMatchesRegularExpression('/' . $pattern . '/', $this->faker->regexify($pattern), 'Regexify supports ' . $message);
    }

    public function testOptionalReturnsProviderValueWhenCalledWithWeight1(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        self::assertNotNull($faker->optional(100)->randomDigit);
    }

    public function testOptionalReturnsNullWhenCalledWithWeight0(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        self::assertNull($faker->optional(0)->randomDigit);
    }

    public function testOptionalAllowsChainingPropertyAccess(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $faker->addProvider(new \ArrayObject([1])); // hack because method_exists forbids stubs
        self::assertEquals(1, $faker->optional(100)->count);
        self::assertNull($faker->optional(0)->count);
    }

    public function testOptionalAllowsChainingMethodCall(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $faker->addProvider(new \ArrayObject([1])); // hack because method_exists forbids stubs
        self::assertEquals(1, $faker->optional(100)->count());
        self::assertNull($faker->optional(0)->count());
    }

    public function testOptionalAllowsChainingProviderCallRandomlyReturnNull(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $values = [];

        for ($i = 0; $i < 10; ++$i) {
            $values[] = $faker->optional()->randomDigit;
        }
        self::assertContains(null, $values);

        $values = [];

        for ($i = 0; $i < 10; ++$i) {
            $values[] = $faker->optional(0.5)->randomDigit;
        }
        self::assertContains(null, $values);
    }

    /**
     * @see https://github.com/fzaninotto/Faker/issues/265
     *
     * @requires PHP < 8.3
     */
    public function testOptionalPercentageAndWeight(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $faker->addProvider(new \Faker\Provider\Miscellaneous($faker));

        $valuesOld = [];
        $valuesNew = [];

        for ($i = 0; $i < 10000; ++$i) {
            $valuesOld[] = $faker->optional(0.5)->boolean(100);
            $valuesNew[] = $faker->optional(50)->boolean(100);
        }

        self::assertEquals(
            round(array_sum($valuesOld) / 10000, 2),
            round(array_sum($valuesNew) / 10000, 2),
        );
    }

    public function testUniqueAllowsChainingPropertyAccess(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $faker->addProvider(new \ArrayObject([1])); // hack because method_exists forbids stubs
        self::assertEquals(1, $faker->unique()->count);
    }

    public function testUniqueAllowsChainingMethodCall(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $faker->addProvider(new \ArrayObject([1])); // hack because method_exists forbids stubs
        self::assertEquals(1, $faker->unique()->count());
    }

    public function testUniqueReturnsOnlyUniqueValues(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $values = [];

        for ($i = 0; $i < 10; ++$i) {
            $values[] = $faker->unique()->randomDigit;
        }
        sort($values);
        self::assertEquals([0, 1, 2, 3, 4, 5, 6, 7, 8, 9], $values);
    }

    public function testUniqueThrowsExceptionWhenNoUniqueValueCanBeGenerated(): void
    {
        $this->expectException(\OverflowException::class);
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));

        for ($i = 0; $i < 11; ++$i) {
            $faker->unique()->randomDigit;
        }
    }

    public function testUniqueCanResetUniquesWhenPassedTrueAsArgument(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $values = [];

        for ($i = 0; $i < 10; ++$i) {
            $values[] = $faker->unique()->randomDigit;
        }
        $values[] = $faker->unique(true)->randomDigit;

        for ($i = 0; $i < 9; ++$i) {
            $values[] = $faker->unique()->randomDigit;
        }
        sort($values);
        self::assertEquals([0, 0, 1, 1, 2, 2, 3, 3, 4, 4, 5, 5, 6, 6, 7, 7, 8, 8, 9, 9], $values);
    }

    public function testValidAllowsChainingPropertyAccess(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        self::assertLessThan(10, $faker->valid()->randomDigit);
    }

    public function testValidAllowsChainingMethodCall(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        self::assertLessThan(10, $faker->valid()->numberBetween(5, 9));
    }

    public function testValidReturnsOnlyValidValues(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $values = [];
        $evenValidator = static function ($digit) {
            return $digit % 2 === 0;
        };

        for ($i = 0; $i < 50; ++$i) {
            $values[$faker->valid($evenValidator)->randomDigit] = true;
        }
        $uniqueValues = array_keys($values);
        sort($uniqueValues);
        self::assertEquals([0, 2, 4, 6, 8], $uniqueValues);
    }

    public function testValidThrowsExceptionWhenNoValidValueCanBeGenerated(): void
    {
        $this->expectException(\OverflowException::class);
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $evenValidator = static function ($digit) {
            return $digit % 2 === 0;
        };

        for ($i = 0; $i < 11; ++$i) {
            $faker->valid($evenValidator)->randomElement([1, 3, 5, 7, 9]);
        }
    }

    public function testValidThrowsExceptionWhenParameterIsNotCallable(): void
    {
        $faker = new \Faker\Generator();
        $faker->addProvider(new \Faker\Provider\Base($faker));
        $this->expectException(\TypeError::class);
        $faker->valid(12)->randomElement([1, 3, 5, 7, 9]);
    }

    public function testRandomElementsThrowsWhenRequestingTooManyKeys(): void
    {
        $this->expectException(\LengthException::class);
        $this->expectExceptionMessage('Cannot get 2 elements, only 1 in array');
        $this->faker->randomElements(['foo'], 2);
    }

    public function testRandomElementsRejectsInvalidArgument(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf(
            'Argument for parameter $array needs to be array, an instance of %s, or an instance of %s, got %s instead.',
            \UnitEnum::class,
            \Traversable::class,
            \stdClass::class,
        ));

        $this->faker->randomElements(new \stdClass());
    }

    public function testRandomElementRejectsInvalidArgument(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf(
            'Argument for parameter $array needs to be array, an instance of %s, or an instance of %s, got %s instead.',
            \UnitEnum::class,
            \Traversable::class,
            'string',
        ));

        $this->faker->randomElement('foo');
    }

    public function testRandomElementsWorksWithoutArgument(): void
    {
        self::assertCount(1, $this->faker->randomElements(), 'Should work without any input');
    }

    public function testRandomElementsReturnsRandomCountWhenNull(): void
    {
        self::assertCount(2, $this->faker->randomElements(['foo', 'bar', 'baz'], null), 'Should return random count when null');
    }

    public function testRandomElementsWorksWithEmptyArray(): void
    {
        $randomElements = $this->faker->randomElements([], 0);

        self::assertIsArray($randomElements);
        self::assertCount(0, $randomElements);
    }

    public function testRandomElementsWorksWithEmptyTraversable(): void
    {
        $randomElements = $this->faker->randomElements(new \ArrayIterator(), 0);

        self::assertIsArray($randomElements);
        self::assertCount(0, $randomElements);
    }

    public function testRandomElementsWorksWithNonEmptyTraversable(): void
    {
        $randomElements = $this->faker->randomElements(['foo', 'bar', 'baz'], 3);

        self::assertContains('foo', $randomElements);
        self::assertContains('bar', $randomElements);
        self::assertContains('baz', $randomElements);
    }

    public function testRandomElementsWorksWithAllowDuplicates(): void
    {
        $randomElements = $this->faker->randomElements(['foo', 'bar'], 3, true);

        self::assertCount(3, $randomElements);
        self::assertContainsOnly('string', $randomElements);
    }

    /**
     * @requires PHP 8.1
     */
    public function testRandomElementsWithEnum(): void
    {
        $count = 2;

        $randomElements = $this->faker->randomElements(Fixture\Enum\BackedEnum::class, $count);

        self::assertCount($count, $randomElements);
        self::assertContainsOnlyInstancesOf(Fixture\Enum\BackedEnum::class, $randomElements);
    }

    /**
     * @requires PHP 8.1
     */
    public function testRandomElementWithEnum(): void
    {
        $randomElement = $this->faker->randomElement(Fixture\Enum\BackedEnum::class);

        self::assertInstanceOf(Fixture\Enum\BackedEnum::class, $randomElement);
    }

    protected function getProviders(): iterable
    {
        yield new BaseProvider($this->faker);
    }
}

/**
 * @group legacy
 */
final class Collection extends \ArrayObject
{
}
