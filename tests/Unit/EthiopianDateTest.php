<?php

namespace Tests\Unit;

use App\Support\EthiopianDate;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class EthiopianDateTest extends TestCase
{
    public function test_converts_known_gregorian_dates(): void
    {
        $cases = [
            ['2026-09-11', 2019, 1, 1],
            ['2026-12-19', 2019, 4, 10],
            ['2023-09-11', 2016, 1, 1],
            ['2024-09-11', 2017, 1, 1],
            ['2020-11-11', 2013, 3, 2],
        ];

        foreach ($cases as [$gregorian, $year, $month, $day]) {
            $ethiopian = EthiopianDate::fromGregorian($gregorian);

            $this->assertSame($year, $ethiopian->year);
            $this->assertSame($month, $ethiopian->month);
            $this->assertSame($day, $ethiopian->day);
        }
    }

    public function test_converts_known_ethiopian_dates_back_to_gregorian(): void
    {
        $cases = [
            [2019, 1, 1, '2026-09-11'],
            [2019, 4, 10, '2026-12-19'],
            [2016, 1, 1, '2023-09-11'],
            [2015, 13, 6, '2023-09-11'],
        ];

        foreach ($cases as [$year, $month, $day, $gregorian]) {
            $date = EthiopianDate::fromEthiopian($year, $month, $day);

            $this->assertSame($gregorian, $date->toGregorian()->toDateString());
        }
    }

    public function test_round_trips_dates_in_common_and_leap_years(): void
    {
        foreach ([2016, 2019] as $year) {
            for ($month = 1; $month <= 12; $month++) {
                foreach ([1, 15, 30] as $day) {
                    $date = EthiopianDate::fromEthiopian($year, $month, $day);
                    $converted = EthiopianDate::fromGregorian($date->toGregorian());

                    $this->assertSame([$year, $month, $day], [
                        $converted->year,
                        $converted->month,
                        $converted->day,
                    ]);
                }
            }
        }
    }

    public function test_pagume_has_six_days_only_in_leap_years(): void
    {
        $this->assertTrue(EthiopianDate::isLeapYear(2015));
        $this->assertFalse(EthiopianDate::isLeapYear(2016));
        $this->assertSame('2023-09-11', EthiopianDate::fromEthiopian(2015, 13, 6)->toGregorian()->toDateString());

        $this->expectException(InvalidArgumentException::class);
        EthiopianDate::fromEthiopian(2016, 13, 6);
    }

    public function test_formats_dates_in_english_and_amharic(): void
    {
        $date = EthiopianDate::fromGregorian('2026-12-19');

        $this->assertSame('10 Tahsas 2019', $date->format('en'));
        $this->assertSame('10 ታህሳስ 2019', $date->format('am'));
        $this->assertSame('10 Tahsas 2019 (2026-12-19)', $date->formatWithGregorian('en'));
        $this->assertSame('Meskerem', EthiopianDate::monthNames('en')[0]);
        $this->assertSame('መስከረም', EthiopianDate::monthNames('am')[0]);
    }
}
