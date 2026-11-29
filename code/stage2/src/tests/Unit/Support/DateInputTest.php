<?php

namespace Tests\Unit\Support;

use App\Exceptions\ApiException;
use App\Support\DateInput;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * DateInput holds the strict date rules from Stage 1's src/Validator.php.
 * The acceptance tests only try a few bad dates (E03-V, E11-V); these tests
 * cover the rest of the rules directly, without a server or database.
 */
class DateInputTest extends TestCase
{
    public function test_parses_a_utc_timestamp_with_milliseconds(): void
    {
        [$value, $dateOnly] = DateInput::parse('2026-11-01T08:00:00.123Z', 'from');

        $this->assertSame('2026-11-01T08:00:00.123+00:00', $value->format('Y-m-d\TH:i:s.vP'));
        $this->assertFalse($dateOnly);
    }

    public function test_converts_an_offset_timestamp_to_utc(): void
    {
        [$value] = DateInput::parse('2026-11-01T10:00:00+02:00', 'from');

        $this->assertSame('2026-11-01T08:00:00+00:00', $value->format('Y-m-d\TH:i:sP'));
    }

    public function test_parses_a_plain_date_as_midnight_utc_when_allowed(): void
    {
        [$value, $dateOnly] = DateInput::parse('2026-11-01', 'to', true);

        $this->assertSame('2026-11-01T00:00:00+00:00', $value->format('Y-m-d\TH:i:sP'));
        $this->assertTrue($dateOnly);
    }

    public function test_rejects_a_plain_date_when_only_timestamps_are_allowed(): void
    {
        $e = $this->parseError('2026-11-01', 'startTimeUtc', false);

        $this->assertSame('startTimeUtc must be an ISO 8601 UTC timestamp.', $e->getMessage());
    }

    /** @return array<string, array{mixed}> */
    public static function invalidValues(): array
    {
        return [
            'relative word'          => ['yesterday'],
            'impossible date'        => ['2026-02-30'],
            'impossible timestamp'   => ['2026-02-30T00:00:00Z'],
            'no time zone'           => ['2026-11-01T08:00:00'],
            'empty string'           => [''],
            'number'                 => [20261101],
            'null'                   => [null],
            'array'                  => [['2026-11-01']],
        ];
    }

    #[DataProvider('invalidValues')]
    public function test_rejects_invalid_values_with_a_400(mixed $value): void
    {
        $e = $this->parseError($value, 'from', true);

        $this->assertSame(400, $e->status);
        $this->assertSame('BAD_REQUEST', $e->errorCode);
        $this->assertSame('from must be YYYY-MM-DD or an ISO 8601 UTC timestamp.', $e->getMessage());
    }

    public function test_range_without_from_or_to_is_open_on_both_ends(): void
    {
        $range = DateInput::range([]);

        $this->assertNull($range->from);
        $this->assertNull($range->to);
    }

    public function test_range_rejects_from_after_to(): void
    {
        try {
            DateInput::range(['from' => '2026-11-02', 'to' => '2026-11-01']);
            $this->fail('Expected an ApiException.');
        } catch (ApiException $e) {
            $this->assertSame(400, $e->status);
            $this->assertSame('from must not be after to.', $e->getMessage());
        }
    }

    public function test_range_allows_from_and_to_on_the_same_date(): void
    {
        $range = DateInput::range(['from' => '2026-11-01', 'to' => '2026-11-01']);

        // The date-only "to" includes the whole day: the range ends at the next midnight.
        $this->assertSame('2026-11-02 00:00:00', $range->to->format('Y-m-d H:i:s'));
        $this->assertTrue($range->toIsExclusive);
    }

    public function test_db_formats_a_datetime3_value_in_utc(): void
    {
        $value = new DateTimeImmutable('2026-11-01T10:00:00.123+02:00');

        $this->assertSame('2026-11-01 08:00:00.123', DateInput::db($value));
    }

    private function parseError(mixed $value, string $name, bool $allowDateOnly): ApiException
    {
        try {
            DateInput::parse($value, $name, $allowDateOnly);
        } catch (ApiException $e) {
            return $e;
        }
        $this->fail('Expected an ApiException for ' . var_export($value, true));
    }
}
