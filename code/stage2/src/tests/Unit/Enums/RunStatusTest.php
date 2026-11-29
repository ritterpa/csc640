<?php

namespace Tests\Unit\Enums;

use App\Enums\RunStatus;
use PHPUnit\Framework\TestCase;

/**
 * RunStatus is the one list of statuses: the per-status counts in the
 * script details and the execution summary are built from it, in case
 * order. These tests pin the order and field names Stage 1 returns.
 */
class RunStatusTest extends TestCase
{
    public function test_the_cases_and_their_order_match_the_api(): void
    {
        $this->assertSame(
            ['Success', 'Failed', 'Cancelled', 'Running'],
            array_map(fn (RunStatus $s) => $s->value, RunStatus::cases())
        );
    }

    public function test_only_running_is_not_final(): void
    {
        $this->assertTrue(RunStatus::Success->isFinal());
        $this->assertTrue(RunStatus::Failed->isFinal());
        $this->assertTrue(RunStatus::Cancelled->isFinal());
        $this->assertFalse(RunStatus::Running->isFinal());
    }

    public function test_finals_lists_the_finished_statuses_in_order(): void
    {
        $this->assertSame([RunStatus::Success, RunStatus::Failed, RunStatus::Cancelled], RunStatus::finals());
    }

    public function test_count_fields_match_stage_1(): void
    {
        $this->assertSame('successfulExecutions', RunStatus::Success->countField());
        $this->assertSame('failedExecutions', RunStatus::Failed->countField());
        $this->assertSame('cancelledExecutions', RunStatus::Cancelled->countField());
        $this->assertSame('runningExecutions', RunStatus::Running->countField());
    }
}
