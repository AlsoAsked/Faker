<?php

namespace Faker\Test\Provider;

use Faker\Provider\DateTime as DateTimeProvider;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class DateTimeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->defaultTz = 'UTC';
        DateTimeProvider::setDefaultTimezone($this->defaultTz);
    }

    protected function tearDown(): void
    {
        DateTimeProvider::setDefaultTimezone();
    }

    public function testPreferDefaultTimezoneOverSystemTimezone(): void
    {
        /**
         * Set the system timezone to something *other* than the timezone used
         * in setUp().
         */
        $originalSystemTimezone = date_default_timezone_get();
        $systemTimezone = 'Antarctica/Vostok';
        date_default_timezone_set($systemTimezone);

        /**
         * Get a new date/time value and assert that it prefers the default
         * timezone over the system timezone.
         */
        $date = $this->faker->dateTime();
        self::assertNotSame($systemTimezone, $date->getTimezone()->getName());
        self::assertSame($this->defaultTz, $date->getTimezone()->getName());

        /**
         * Restore the system timezone.
         */
        date_default_timezone_set($originalSystemTimezone);
    }

    public function testUseSystemTimezoneWhenDefaultTimezoneIsNotSet(): void
    {
        /**
         * Set the system timezone to something *other* than the timezone used
         * in setUp() *and* reset the default timezone.
         */
        $originalSystemTimezone = date_default_timezone_get();
        $originalDefaultTimezone = DateTimeProvider::getDefaultTimezone();
        $systemTimezone = 'Antarctica/Vostok';
        date_default_timezone_set($systemTimezone);
        DateTimeProvider::setDefaultTimezone();

        /**
         * Get a new date/time value and assert that it uses the system timezone
         * and not the system timezone.
         */
        $date = $this->faker->dateTime();
        self::assertSame($systemTimezone, $date->getTimezone()->getName());
        self::assertNotSame($this->defaultTz, $date->getTimezone()->getName());

        /**
         * Restore the system timezone.
         */
        date_default_timezone_set($originalSystemTimezone);
    }

    public function testUnixTime(): void
    {
        $timestamp = $this->faker->unixTime();
        self::assertIsInt($timestamp);
        self::assertGreaterThanOrEqual(0, $timestamp);
        self::assertLessThanOrEqual(time(), $timestamp);
    }

    public function testDateTime(): void
    {
        $date = $this->faker->dateTime();
        self::assertInstanceOf('\DateTime', $date);
        self::assertGreaterThanOrEqual(new \DateTime('@0'), $date);
        self::assertLessThanOrEqual(new \DateTime(), $date);
        self::assertEquals(new \DateTimeZone($this->defaultTz), $date->getTimezone());
    }

    public function testDateTimeWithTimezone(): void
    {
        $date = $this->faker->dateTime('now', 'America/New_York');
        self::assertEquals($date->getTimezone(), new \DateTimeZone('America/New_York'));
    }

    public function testDateTimeAD(): void
    {
        $date = $this->faker->dateTimeAD();
        self::assertInstanceOf('\DateTime', $date);
        self::assertGreaterThanOrEqual(new \DateTime('0000-01-01 00:00:00'), $date);
        self::assertLessThanOrEqual(new \DateTime(), $date);
        self::assertEquals(new \DateTimeZone($this->defaultTz), $date->getTimezone());
    }

    public function testDateTimeThisCentury(): void
    {
        $date = $this->faker->dateTimeThisCentury();
        self::assertInstanceOf('\DateTime', $date);
        self::assertGreaterThanOrEqual(new \DateTime('-100 year'), $date);
        self::assertLessThanOrEqual(new \DateTime(), $date);
        self::assertEquals(new \DateTimeZone($this->defaultTz), $date->getTimezone());
    }

    public function testDateTimeThisDecade(): void
    {
        $date = $this->faker->dateTimeThisDecade();
        self::assertInstanceOf('\DateTime', $date);
        self::assertGreaterThanOrEqual(new \DateTime('-10 year'), $date);
        self::assertLessThanOrEqual(new \DateTime(), $date);
        self::assertEquals(new \DateTimeZone($this->defaultTz), $date->getTimezone());
    }

    public function testDateTimeThisYear(): void
    {
        $date = $this->faker->dateTimeThisYear();
        self::assertInstanceOf('\DateTime', $date);
        self::assertGreaterThanOrEqual(new \DateTime('first day of january this year'), $date);
        self::assertLessThanOrEqual(new \DateTime(), $date);
        self::assertEquals(new \DateTimeZone($this->defaultTz), $date->getTimezone());
    }

    public function testDateTimeThisMonth(): void
    {
        $date = $this->faker->dateTimeThisMonth();
        self::assertInstanceOf('\DateTime', $date);
        self::assertGreaterThanOrEqual(new \DateTime('-1 month'), $date);
        self::assertLessThanOrEqual(new \DateTime(), $date);
        self::assertEquals(new \DateTimeZone($this->defaultTz), $date->getTimezone());
    }

    public function testDateTimeThisCenturyWithTimezone(): void
    {
        $date = $this->faker->dateTimeThisCentury('now', 'America/New_York');
        self::assertEquals($date->getTimezone(), new \DateTimeZone('America/New_York'));
    }

    public function testDateTimeThisDecadeWithTimezone(): void
    {
        $date = $this->faker->dateTimeThisDecade('now', 'America/New_York');
        self::assertEquals($date->getTimezone(), new \DateTimeZone('America/New_York'));
    }

    public function testDateTimeThisYearWithTimezone(): void
    {
        $date = $this->faker->dateTimeThisYear('now', 'America/New_York');
        self::assertEquals($date->getTimezone(), new \DateTimeZone('America/New_York'));
    }

    public function testDateTimeThisMonthWithTimezone(): void
    {
        $date = $this->faker->dateTimeThisMonth('now', 'America/New_York');
        self::assertEquals($date->getTimezone(), new \DateTimeZone('America/New_York'));
    }

    public function testIso8601(): void
    {
        $date = $this->faker->iso8601();
        self::assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}[+-Z](\d{4})?$/', $date);
        self::assertGreaterThanOrEqual(new \DateTime('@0'), new \DateTime($date));
        self::assertLessThanOrEqual(new \DateTime(), new \DateTime($date));
    }

    public function testDate(): void
    {
        $date = $this->faker->date();
        self::assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $date);
        self::assertGreaterThanOrEqual(new \DateTime('@0'), new \DateTime($date));
        self::assertLessThanOrEqual(new \DateTime(), new \DateTime($date));
    }

    public function testTime(): void
    {
        $date = $this->faker->time();
        self::assertMatchesRegularExpression('/^\d{2}:\d{2}:\d{2}$/', $date);
    }

    /**
     * @dataProvider providerDateTimeBetween
     */
    public function testDateTimeBetween($start, $end): void
    {
        $date = $this->faker->dateTimeBetween($start, $end);
        self::assertInstanceOf('\DateTime', $date);
        self::assertGreaterThanOrEqual(new \DateTime($start), $date);
        self::assertLessThanOrEqual(new \DateTime($end ?: 'now'), $date);
        self::assertEquals(new \DateTimeZone($this->defaultTz), $date->getTimezone());
    }

    public function providerDateTimeBetween()
    {
        return [
            ['-1 year', false],
            ['-1 year', null],
            ['-1 day', '-1 hour'],
            ['-1 day', 'now'],
        ];
    }

    /**
     * @dataProvider providerDateTimeInInterval
     */
    public function testDateTimeInInterval($start, $interval, $isInFuture): void
    {
        $date = $this->faker->dateTimeInInterval($start, $interval);
        self::assertInstanceOf('\DateTime', $date);

        $_interval = \DateInterval::createFromDateString($interval);
        $_start = new \DateTime($start);

        if ($isInFuture) {
            self::assertGreaterThanOrEqual($_start, $date);
            self::assertLessThanOrEqual($_start->add($_interval), $date);
        } else {
            self::assertLessThanOrEqual($_start, $date);
            self::assertGreaterThanOrEqual($_start->add($_interval), $date);
        }
    }

    public function providerDateTimeInInterval()
    {
        return [
            ['-1 year', '+5 days', true],
            ['-1 day', '-1 hour', false],
            ['-1 day', '+1 hour', true],
        ];
    }

    public function testFixedSeedWithMaximumTimestamp(): void
    {
        $max = '2118-03-01 12:00:00';

        $this->faker->seed(1);
        $unixTime = $this->faker->unixTime($max);
        $datetimeAD = $this->faker->dateTimeAD($max);
        $dateTime1 = $this->faker->dateTime($max);
        $dateTimeBetween = $this->faker->dateTimeBetween('2014-03-01 06:00:00', $max);
        $date = $this->faker->date('Y-m-d', $max);
        $time = $this->faker->time('H:i:s', $max);
        $iso8601 = $this->faker->iso8601($max);
        $dateTimeThisCentury = $this->faker->dateTimeThisCentury($max);
        $dateTimeThisDecade = $this->faker->dateTimeThisDecade($max);
        $dateTimeThisMonth = $this->faker->dateTimeThisMonth($max);
        $amPm = $this->faker->amPm($max);
        $dayOfMonth = $this->faker->dayOfMonth($max);
        $dayOfWeek = $this->faker->dayOfWeek($max);
        $month = $this->faker->month($max);
        $monthName = $this->faker->monthName($max);
        $year = $this->faker->year($max);
        $dateTimeThisYear = $this->faker->dateTimeThisYear($max);

        //regenerate Random Date with same seed and same maximum end timestamp
        $this->faker->seed(1);
        self::assertEquals($unixTime, $this->faker->unixTime($max));
        self::assertEquals($datetimeAD, $this->faker->dateTimeAD($max));
        self::assertEquals($dateTime1, $this->faker->dateTime($max));
        self::assertEquals($dateTimeBetween, $this->faker->dateTimeBetween('2014-03-01 06:00:00', $max));
        self::assertEquals($date, $this->faker->date('Y-m-d', $max));
        self::assertEquals($time, $this->faker->time('H:i:s', $max));
        self::assertEquals($iso8601, $this->faker->iso8601($max));
        self::assertEquals($dateTimeThisCentury, $this->faker->dateTimeThisCentury($max));
        self::assertEquals($dateTimeThisDecade, $this->faker->dateTimeThisDecade($max));
        self::assertEquals($dateTimeThisMonth, $this->faker->dateTimeThisMonth($max));
        self::assertEquals($amPm, $this->faker->amPm($max));
        self::assertEquals($dayOfMonth, $this->faker->dayOfMonth($max));
        self::assertEquals($dayOfWeek, $this->faker->dayOfWeek($max));
        self::assertEquals($month, $this->faker->month($max));
        self::assertEquals($monthName, $this->faker->monthName($max));
        self::assertEquals($year, $this->faker->year($max));
        self::assertEquals($dateTimeThisYear, $this->faker->dateTimeThisYear($max));
    }

    public function testTimezone(): void
    {
        $timezone = $this->faker->timezone();
        $countryTimezone = $this->faker->timezone('US');

        self::assertIsString($timezone);
        self::assertContains($timezone, \DateTimeZone::listIdentifiers());
        self::assertIsString($countryTimezone);
        self::assertContains($countryTimezone, \DateTimeZone::listIdentifiers(\DateTimeZone::PER_COUNTRY, 'US'));
    }

    protected function getProviders(): iterable
    {
        yield new DateTimeProvider($this->faker);
    }
}
