<?php

namespace Tests\Unit\Support;

use App\Exceptions\ApiException;
use App\Support\ApiInput;
use Illuminate\Http\Request;
use stdClass;
use Tests\TestCase;

/**
 * ApiInput turns every input problem into a 400 (Stage 1's contract; Laravel
 * would answer 422) and parses JSON bodies itself, because Laravel treats
 * invalid JSON as an empty body. It uses Laravel's validator, so these tests
 * boot the app (Tests\TestCase) but need no database.
 */
class ApiInputTest extends TestCase
{
    public function test_validate_returns_the_validated_values(): void
    {
        $this->assertSame(['limit' => '5'], ApiInput::validate(['limit' => '5', 'extra' => 'x'], ['limit' => 'integer']));
    }

    public function test_validate_turns_the_first_failure_into_a_400(): void
    {
        $e = $this->apiError(fn () => ApiInput::validate(['limit' => 'abc'], ['limit' => 'integer']));

        $this->assertSame(400, $e->status);
        $this->assertSame('BAD_REQUEST', $e->errorCode);
        $this->assertStringContainsString('must be an integer', $e->getMessage());
    }

    public function test_json_object_rejects_invalid_json(): void
    {
        $e = $this->apiError(fn () => ApiInput::jsonObject($this->body('{"scriptName": ')));

        $this->assertSame('Request body must be valid JSON.', $e->getMessage());
    }

    public function test_json_object_rejects_an_empty_body(): void
    {
        $e = $this->apiError(fn () => ApiInput::jsonObject($this->body('')));

        $this->assertSame('Request body must be valid JSON.', $e->getMessage());
    }

    public function test_json_object_rejects_a_list_or_a_scalar(): void
    {
        foreach (['[1,2]', '"text"', '42'] as $json) {
            $e = $this->apiError(fn () => ApiInput::jsonObject($this->body($json)));
            $this->assertSame('Request body must be a JSON object.', $e->getMessage(), $json);
        }
    }

    public function test_json_object_accepts_objects(): void
    {
        $this->assertSame([], ApiInput::jsonObject($this->body('{}')));
        $this->assertSame(['level' => 'Warning'], ApiInput::jsonObject($this->body('{"level":"Warning"}')));
    }

    public function test_json_value_keeps_objects_as_objects(): void
    {
        $empty = ApiInput::jsonValue($this->body('{"parameters":{}}'), 'parameters');
        $numbered = ApiInput::jsonValue($this->body('{"jsonData":{"0":"x"}}'), 'jsonData');

        $this->assertInstanceOf(stdClass::class, $empty);
        $this->assertSame('{"0":"x"}', json_encode($numbered));
        $this->assertNull(ApiInput::jsonValue($this->body('{"other":1}'), 'parameters'));
    }

    public function test_guid_is_lowercased(): void
    {
        $this->assertSame(
            'abcdef01-2345-4678-9abc-def012345678',
            ApiInput::guid('ABCDEF01-2345-4678-9ABC-DEF012345678', 'runId')
        );
    }

    public function test_guid_rejects_other_values(): void
    {
        foreach (['not-a-guid', '', 123, null] as $value) {
            $e = $this->apiError(fn () => ApiInput::guid($value, 'runId'));
            $this->assertSame('runId must be a GUID.', $e->getMessage());
        }
    }

    public function test_positive_int_accepts_numeric_strings(): void
    {
        $this->assertSame(5, ApiInput::positiveInt('5', 'scriptId'));
        $this->assertSame(ApiInput::INT_MAX, ApiInput::positiveInt((string) ApiInput::INT_MAX, 'scriptId'));
    }

    public function test_positive_int_rejects_zero_too_large_and_non_numbers(): void
    {
        foreach ([0, '0', ApiInput::INT_MAX + 1, 'abc', '-1'] as $value) {
            $e = $this->apiError(fn () => ApiInput::positiveInt($value, 'scriptId'));
            $this->assertSame(400, $e->status, var_export($value, true));
        }
    }

    public function test_paging_defaults(): void
    {
        $this->assertSame(['page' => 1, 'limit' => 50], ApiInput::paging([]));
        $this->assertSame(['page' => 1, 'limit' => 20], ApiInput::paging([], 20));
        $this->assertSame(['page' => 3, 'limit' => 100], ApiInput::paging(['page' => '3', 'limit' => '100']));
    }

    public function test_paging_rejects_out_of_range_values(): void
    {
        foreach ([['limit' => '101'], ['limit' => '0'], ['page' => '0'], ['page' => 'x']] as $query) {
            $e = $this->apiError(fn () => ApiInput::paging($query));
            $this->assertSame(400, $e->status, json_encode($query));
        }
    }

    private function body(string $json): Request
    {
        return Request::create('/api/v1/runs', 'POST', content: $json);
    }

    private function apiError(callable $call): ApiException
    {
        try {
            $call();
        } catch (ApiException $e) {
            return $e;
        }
        $this->fail('Expected an ApiException.');
    }
}
