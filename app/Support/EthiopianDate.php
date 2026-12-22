<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use InvalidArgumentException;

/**
 * Converts between Gregorian and Ethiopian calendars using Julian Day Numbers.
 * Gregorian dates remain the stored source of truth.
 */
final class EthiopianDate
{
    // Julian Day Number of Ethiopian 1/1/1 (Gregorian 27 August 8 CE).
    private const EPOCH_JDN = 1724221;

    private const MONTHS_EN = [
        'Meskerem', 'Tikimt', 'Hidar', 'Tahsas', 'Tir', 'Yekatit',
        'Megabit', 'Miyazya', 'Ginbot', 'Sene', 'Hamle', 'Nehasse', 'Pagume',
    ];

    private const MONTHS_AM = [
        'መስከረም', 'ጥቅምት', 'ህዳር', 'ታህሳስ', 'ጥር', 'የካቲት',
        'መጋቢት', 'ሚያዝያ', 'ጉንቦት', 'ሰኔ', 'ሐምሌ', 'ነሐሴ', 'ጳጉሜ',
    ];

    public function __construct(
        public readonly int $year,
        public readonly int $month,
        public readonly int $day,
        public readonly ?CarbonImmutable $gregorianDate = null,
    ) {
        if ($year < 1 || $month < 1 || $month > 13 || $day < 1 || $day > 30) {
            throw new InvalidArgumentException('Invalid Ethiopian date.');
        }

        if ($month === 13 && $day > ($this->isLeapYear($year) ? 6 : 5)) {
            throw new InvalidArgumentException('Pagume has only 5 or 6 days.');
        }
    }

    public static function fromGregorian(DateTimeInterface|string $date): self
    {
        $gregorian = $date instanceof DateTimeInterface
            ? CarbonImmutable::instance($date)->startOfDay()->shiftTimezone('UTC')
            : CarbonImmutable::parse($date)->startOfDay()->shiftTimezone('UTC');

        $jdn = gregoriantojd((int) $gregorian->month, (int) $gregorian->day, (int) $gregorian->year);
        $daysSinceEpoch = $jdn - self::EPOCH_JDN;

        $cycles = intdiv($daysSinceEpoch, 1461);
        $remainder = $daysSinceEpoch - ($cycles * 1461);
        $year = (4 * $cycles) + intdiv($remainder, 365) + 1;

        $yearStartJdn = self::EPOCH_JDN + (365 * ($year - 1)) + intdiv($year - 1, 4);
        $dayOfYear = $jdn - $yearStartJdn;

        $month = min(13, intdiv($dayOfYear, 30) + 1);
        $day = $dayOfYear - (30 * ($month - 1)) + 1;

        return new self($year, $month, $day, $gregorian);
    }

    public static function fromEthiopian(int $year, int $month, int $day): self
    {
        $date = new self($year, $month, $day);

        $jdn = self::EPOCH_JDN
            + (365 * ($year - 1))
            + intdiv($year - 1, 4)
            + (30 * ($month - 1))
            + ($day - 1);

        $parts = explode('/', jdtogregorian($jdn));

        $gregorian = CarbonImmutable::createFromFormat(
            '!n/j/Y',
            "{$parts[0]}/{$parts[1]}/{$parts[2]}",
            'UTC',
        );

        if ($gregorian === false) {
            throw new InvalidArgumentException('Could not convert Ethiopian date.');
        }

        return new self($year, $month, $day, $gregorian);
    }

    public static function today(): self
    {
        return self::fromGregorian(CarbonImmutable::today('Africa/Addis_Ababa'));
    }

    public function toGregorian(): CarbonImmutable
    {
        return $this->gregorianDate ?? self::fromEthiopian($this->year, $this->month, $this->day)->gregorianDate;
    }

    public static function isLeapYear(int $year): bool
    {
        return $year % 4 === 3;
    }

    public function monthName(string $language = 'en'): string
    {
        return $language === 'am'
            ? self::MONTHS_AM[$this->month - 1]
            : self::MONTHS_EN[$this->month - 1];
    }

    /**
     * @return array<int, string>
     */
    public static function monthNames(string $language = 'en'): array
    {
        return $language === 'am' ? self::MONTHS_AM : self::MONTHS_EN;
    }

    public function format(string $language = 'en'): string
    {
        return "{$this->day} {$this->monthName($language)} {$this->year}";
    }

    public function formatWithGregorian(string $language = 'en'): string
    {
        return "{$this->format($language)} ({$this->toGregorian()->toDateString()})";
    }

    /**
     * @return array{year: int, month: int, day: int, gregorian: string, ethiopian: string}
     */
    public function toArray(string $language = 'en'): array
    {
        return [
            'year' => $this->year,
            'month' => $this->month,
            'day' => $this->day,
            'gregorian' => $this->toGregorian()->toDateString(),
            'ethiopian' => $this->format($language),
        ];
    }
}
