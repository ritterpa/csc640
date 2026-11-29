<?php

namespace Tests\Unit\Support;

use App\Support\Format;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use stdClass;

/**
 * Format matches Stage 1's src/Format.php output: ISO 8601 UTC timestamps
 * with milliseconds, and JSON values returned exactly as stored. The {} case
 * guards the bug fixed in commit 4f3aefd, where {} came back as [].
 */
class FormatTest extends TestCase
{
    public function test_timestamp_from_a_database_string(): void
    {
        $this->assertSame('2026-11-01T08:00:00.000Z', Format::timestamp('2026-11-01 08:00:00.000'));
    }

    public function test_timestamp_from_a_date_with_an_offset_is_converted_to_utc(): void
    {
        $value = new DateTimeImmutable('2026-11-01T10:00:00.5+02:00');

        $this->assertSame('2026-11-01T08:00:00.500Z', Format::timestamp($value));
    }

    public function test_timestamp_of_null_is_null(): void
    {
        $this->assertNull(Format::timestamp(null));
    }

    public function test_json_keeps_an_empty_object_as_an_object(): void
    {
        $value = Format::json('{}');

        $this->assertInstanceOf(stdClass::class, $value);
        $this->assertSame('{}', json_encode($value));
    }

    public function test_json_keeps_number_keys_as_an_object(): void
    {
        $this->assertSame('{"0":"x"}', json_encode(Format::json('{"0":"x"}')));
        $this->assertSame('{"5":"five","2":"two"}', json_encode(Format::json('{"5":"five","2":"two"}')));
    }

    public function test_json_keeps_lists_as_lists_and_null_as_null(): void
    {
        $this->assertSame([1, 2], Format::json('[1,2]'));
        $this->assertNull(Format::json(null));
    }

    public function test_json_text_does_not_escape_slashes_or_unicode(): void
    {
        $this->assertSame('{"path":"C:/logs/a.txt","name":"Café"}', Format::jsonText(['path' => 'C:/logs/a.txt', 'name' => 'Café']));
    }

    public function test_json_text_stores_an_empty_object_as_braces(): void
    {
        $this->assertSame('{}', Format::jsonText(new stdClass()));
        $this->assertSame('[]', Format::jsonText([]));
    }

    public function test_json_text_of_null_is_null(): void
    {
        $this->assertNull(Format::jsonText(null));
    }

    public function test_int_or_null(): void
    {
        $this->assertSame(42, Format::intOrNull('42'));
        $this->assertNull(Format::intOrNull(null));
    }
}
