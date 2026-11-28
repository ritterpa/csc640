---
title: "E11 Execution summary"
weight: 12
---

`GET /api/v1/reports/execution-summary`

Totals by status, success rate, and average duration.

**Authentication:** Bearer token, `read` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Query | `from`, `to` | Filter on run start time |
| Query | `team` | Team of the script |
| Query | `scriptId` | Positive integer |

**Output:** Counts by status, `averageDurationMs` (finished runs only), and `successRate` = successful ÷ (successful + failed + cancelled); null when nothing has finished.

**Status codes:** 200 · 400 · 401

## Success example

**Success:** all runs that started in November 2026.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  "http://localhost:8181/api/v1/reports/execution-summary?from=2026-11-01&to=2026-11-30"
```

**Response: 200 OK**

```json
{
  "data": {
    "totalExecutions": 3,
    "successfulExecutions": 1,
    "failedExecutions": 1,
    "cancelledExecutions": 0,
    "runningExecutions": 1,
    "averageDurationMs": 180000,
    "successRate": 0.5
  }
}
```

## Failure example

**Failure:** a date range that ends before it starts.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  "http://localhost:8181/api/v1/reports/execution-summary?from=2026-11-30&to=2026-11-01"
```

**Response: 400 Bad Request**

```json
{
  "error": {
    "code": "BAD_REQUEST",
    "message": "from must not be after to."
  }
}
```
