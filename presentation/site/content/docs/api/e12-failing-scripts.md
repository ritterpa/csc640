---
title: "E12 Failing scripts"
weight: 13
---

`GET /api/v1/reports/failing-scripts`

Scripts ranked by number of failed runs; scripts with no failures are left out.

**Authentication:** Bearer token, `read` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Query | `from`, `to` | Filter on run start time |
| Query | `team` | Team of the script |
| Query | `limit` | 1–100 (default 10) |

**Output:** Array: `scriptId`, `scriptName`, `team`, `failureCount`, `totalExecutions`, `failureRate`, `lastFailureUtc`.

**Status codes:** 200 · 400 · 401

## Success example

**Success:** scripts with at least one failure.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  "http://localhost:8181/api/v1/reports/failing-scripts?limit=5"
```

**Response: 200 OK**

```json
{
  "data": [
    {
      "scriptId": 1,
      "scriptName": "Test-BackupServers",
      "team": "Infrastructure",
      "failureCount": 1,
      "totalExecutions": 2,
      "failureRate": 0.5,
      "lastFailureUtc": "2026-11-02T08:01:00.000Z"
    }
  ]
}
```

## Failure example

**Failure:** limit must be at least 1.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  "http://localhost:8181/api/v1/reports/failing-scripts?limit=0"
```

**Response: 400 Bad Request**

```json
{
  "error": {
    "code": "BAD_REQUEST",
    "message": "The limit field must be at least 1."
  }
}
```
