---
title: "E03 List runs"
weight: 4
---

`GET /api/v1/runs`

Run history, newest first, with filters and paging.

**Authentication:** Bearer token, `read` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Query | `scriptId` | Positive integer |
| Query | `status` | Running, Success, Failed, or Cancelled |
| Query | `from`, `to` | YYYY-MM-DD or ISO 8601 UTC; a date-only `to` includes that whole day |
| Query | `page`, `limit` | Page from 1 (default 1); limit 1–100 (default 50) |

**Output:** Array of runs (`runId`, `scriptId`, `scriptName`, `startTimeUtc`, `endTimeUtc`, `status`, `durationMs`, `computerName`, `userName`) and `pagination` (`page`, `limit`, `total`).

**Status codes:** 200 · 400 (invalid filter, or `from` after `to`) · 401

## Success example

**Success:** failed runs of script 1.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  "http://localhost:8181/api/v1/runs?scriptId=1&status=Failed"
```

**Response: 200 OK**

```json
{
  "data": [
    {
      "runId": "22222222-2222-4222-8222-222222222222",
      "scriptId": 1,
      "scriptName": "Test-BackupServers",
      "startTimeUtc": "2026-11-02T08:00:00.000Z",
      "endTimeUtc": "2026-11-02T08:01:00.000Z",
      "status": "Failed",
      "durationMs": 60000,
      "computerName": "SRV01",
      "userName": "svc-ops"
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 50,
    "total": 1
  }
}
```

## Failure example

**Failure:** a status value that is not allowed.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  "http://localhost:8181/api/v1/runs?status=Bogus"
```

**Response: 400 Bad Request**

```json
{
  "error": {
    "code": "BAD_REQUEST",
    "message": "The selected status is invalid."
  }
}
```
