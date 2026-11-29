<?php

namespace Tests\Unit\Support;

use App\Support\DateRange;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

/**
 * DateRange holds the rule that a date-only "to" includes that whole day,
 * which Stage 1 applies in its report and run-list queries. Getting the
 * exclusive end wrong would silently drop or add a day of runs.
 */
class DateRangeTest extends TestCase
{
    public function test_a_date_only_to_ends_at_the_next_midnight_exclusive(): void
    {
        $range = DateRange::between(null, $this->utc('2026-11-01 00:00:00'), true);

        $this->assertSame('2026-11-02 00:00:00', $range->to->format('Y-m-d H:i:s'));
        $this->assertTrue($range->toIsExclusive);
    }

    public function test_a_timestamp_to_is_kept_and_inclusive(): void
    {
        $range = DateRange::between(null, $this->utc('2026-11-01 08:30:00'));

        $this->assertSame('2026-11-01 08:30:00', $range->to->format('Y-m-d H:i:s'));
        $this->assertFalse($range->toIsExclusive);
    }

    public function test_an_open_range_never_starts_after_its_end(): void
    {
        $this->assertFalse(DateRange::between(null, null)->startsAfterEnd());
        $this->assertFalse(DateRange::between($this->utc('2026-11-01 00:00:00'), null)->startsAfterEnd());
        $this->assertFalse(DateRange::between(null, $this->utc('2026-11-01 00:00:00'), true)->startsAfterEnd());
    }

    public function test_equal_ends_are_empty_only_when_the_end_is_exclusive(): void
    {
        $day = $this->utc('2026-11-01 00:00:00');

        // Inclusive: from == to still contains that instant.
        $this->assertFalse(DateRange::between($day, $day)->startsAfterEnd());
        // Exclusive: from = Nov 2 00:00, to = Nov 1 (date-only) ends at Nov 2 00:00, so nothing is left.
        $this->assertTrue(DateRange::between($day->modify('+1 day'), $day, true)->startsAfterEnd());
    }

    public function test_from_after_a_timestamp_to_starts_after_the_end(): void
    {
        $range = DateRange::between($this->utc('2026-11-02 00:00:00'), $this->utc('2026-11-01 23:59:59'));

        $this->assertTrue($range->startsAfterEnd());
    }

    private function utc(string $value): DateTimeImmutable
    {
        return new DateTimeImmutable($value, new \DateTimeZone('UTC'));
    }
}
