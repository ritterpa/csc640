---
title: "E08 Add a log entry"
weight: 9
---

`POST /api/v1/runs/{runId}/logs`

Adds a log entry to a run.

**Authentication:** Bearer token, `write` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Path | `runId` | GUID of an existing run |
| Body | `level` | Required: one of the six levels |
| Body | `timestampUtc` | Optional ISO 8601 (default: now) |
| Body | others | `eventName`, `message`, `category`, `functionName`, `lineNumber`, `durationMs`, `jsonData` (any JSON) |

**Output:** 201 with the created entry, including its new `logId`.

**Status codes:** 201 · 400 · 401 · 403 · 404

## Success example

**Success:** add a log entry to run R1.

```bash
curl -s -X POST \
  -H "Authorization: Bearer $WRITE" \
  -H 'Content-Type: application/json' \
  -d '{"timestampUtc": "2026-11-01T08:06:00.000Z",
      "level": "Information", "eventName": "Verify",
      "message": "Verification passed",
      "jsonData": {"files": 1200}}' \
  http://localhost:8181/api/v1/runs/11111111-1111-4111-8111-111111111111/logs
```

**Response: 201 Created**

```json
{
  "data": {
    "logId": 6,
    "runId": "11111111-1111-4111-8111-111111111111",
    "timestampUtc": "2026-11-01T08:06:00.000Z",
    "level": "Information",
    "eventName": "Verify",
    "message": "Verification passed",
    "category": null,
    "functionName": null,
    "lineNumber": null,
    "durationMs": null,
    "jsonData": {
      "files": 1200
    }
  }
}
```

## Failure example

**Failure:** "Loud" is not a log level.

```bash
curl -s -X POST \
  -H "Authorization: Bearer $WRITE" \
  -H 'Content-Type: application/json' \
  -d '{"timestampUtc": "2026-11-01T08:06:00.000Z", "level": "Loud",
      "eventName": "Verify"}' \
  http://localhost:8181/api/v1/runs/11111111-1111-4111-8111-111111111111/logs
```

**Response: 400 Bad Request**

```json
{
  "error": {
    "code": "BAD_REQUEST",
    "message": "The selected level is invalid."
  }
}
```
