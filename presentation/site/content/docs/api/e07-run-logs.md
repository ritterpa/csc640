---
title: "E07 Run logs"
weight: 8
---

`GET /api/v1/runs/{runId}/logs`

Log entries for a run, oldest first.

**Authentication:** Bearer token, `read` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Path | `runId` | GUID |
| Query | `level` | Trace, Debug, Information, Warning, Error, or Critical |
| Query | `eventName` | Exact event name |
| Query | `from`, `to` | Same rules as `GET /runs` |

**Output:** Array of entries: `logId`, `runId`, `timestampUtc`, `level`, `eventName`, `message`, `category`, `functionName`, `lineNumber`, `durationMs`, `jsonData`.

**Status codes:** 200 · 400 · 401 · 404 (run not found)

## Success example

**Success:** only the Warning entries of run R1.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  "http://localhost:8181/api/v1/runs/11111111-1111-4111-8111-111111111111/logs?level=Warning"
```

**Response: 200 OK**

```json
{
  "data": [
    {
      "logId": 2,
      "runId": "11111111-1111-4111-8111-111111111111",
      "timestampUtc": "2026-11-01T08:03:00.000Z",
      "level": "Warning",
      "eventName": "SlowDisk",
      "message": "Disk latency high",
      "category": null,
      "functionName": null,
      "lineNumber": null,
      "durationMs": null,
      "jsonData": null
    }
  ]
}
```

## Failure example

**Failure:** logs for a run that does not exist.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/runs/99999999-9999-4999-8999-999999999999/logs
```

**Response: 404 Not Found**

```json
{
  "error": {
    "code": "NOT_FOUND",
    "message": "Run 99999999-9999-4999-8999-999999999999 was not found."
  }
}
```
