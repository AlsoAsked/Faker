<?php

namespace Faker\Test\Provider;

use Faker\Generator;
use Faker\Provider\Base;
use Faker\Provider\Lorem;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class LoremTest extends TestCase
{
    private Generator $testableFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testableFaker = new Generator();
        $this->testableFaker->seed(1);
        $this->testableFaker->addProvider(new TestableLorem($this->testableFaker));
    }

    public function testTextThrowsExceptionWhenAskedTextSizeLessThan5(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->faker->text(4);
    }

    public function testTextReturnsWordsWhenAskedSizeLessThan25(): void
    {
        self::assertEquals('Word word word word.', $this->testableFaker->text(24));
    }

    public function testTextReturnsSentencesWhenAskedSizeLessThan100(): void
    {
        self::assertEquals('This is a test sentence. This is a test sentence. This is a test sentence.', $this->testableFaker->text(99));
    }

    public function testTextReturnsParagraphsWhenAskedSizeGreaterOrEqualThanThan100(): void
    {
        self::assertEquals('This is a test paragraph. It has three sentences. Exactly three.', $this->testableFaker->text(100));
    }

    public function testSentenceWithZeroNbWordsReturnsEmptyString(): void
    {
        self::assertEquals('', $this->faker->sentence(0));
    }

    public function testSentenceWithNegativeNbWordsReturnsEmptyString(): void
    {
        self::assertEquals('', $this->faker->sentence(-1));
    }

    public function testParagraphWithZeroNbSentencesReturnsEmptyString(): void
    {
        self::assertEquals('', $this->faker->paragraph(0));
    }

    public function testParagraphWithNegativeNbSentencesReturnsEmptyString(): void
    {
        self::assertEquals('', $this->faker->paragraph(-1));
    }

    public function testSentenceWithPositiveNbWordsReturnsAtLeastOneWord(): void
    {
        $sentence = $this->faker->sentence(1);

        self::assertGreaterThan(1, strlen($sentence));
        self::assertGreaterThanOrEqual(1, count(explode(' ', $sentence)));
    }

    public function testParagraphWithPositiveNbSentencesReturnsAtLeastOneWord(): void
    {
        $paragraph = $this->faker->paragraph(1);

        self::assertGreaterThan(1, strlen($paragraph));
        self::assertGreaterThanOrEqual(1, count(explode(' ', $paragraph)));
    }

    public function testWordssAsText(): void
    {
        $words = $this->testableFaker->words(2, true);

        self::assertEquals('word word', $words);
    }

    public function testSentencesAsText(): void
    {
        $sentences = $this->testableFaker->sentences(2, true);

        self::assertEquals('This is a test sentence. This is a test sentence.', $sentences);
    }

    public function testParagraphsAsText(): void
    {
        $paragraphs = $this->testableFaker->paragraphs(2, true);

        $expected = "This is a test paragraph. It has three sentences. Exactly three.\n\nThis is a test paragraph. It has three sentences. Exactly three.";
        self::assertEquals($expected, $paragraphs);
    }

    protected function getProviders(): iterable
    {
        yield new Base($this->faker);

        yield new Lorem($this->faker);
    }
}

/**
 * @group legacy
 */
final class TestableLorem extends Lorem
{
    public function word()
    {
        return 'word';
    }

    public function sentence($nbWords = 5, $variableNbWords = true)
    {
        return 'This is a test sentence.';
    }

    public function paragraph($nbSentences = 3, $variableNbSentences = true)
    {
        return 'This is a test paragraph. It has three sentences. Exactly three.';
    }
}
