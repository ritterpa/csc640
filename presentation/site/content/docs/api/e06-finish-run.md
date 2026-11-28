---
title: "E06 Finish a run"
weight: 7
---

`PATCH /api/v1/runs/{runId}`

Finishes or updates a run. The server computes `durationMs` from the start and end times.

**Authentication:** Bearer token, `write` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Path | `runId` | GUID |
| Body | `status` | Required: Success, Failed, or Cancelled |
| Body | `endTimeUtc` | Optional ISO 8601 (default: now); not before the start |
| Body | `message` | Optional text |

**Output:** The updated run, with all the fields of `GET /runs/{runId}`.

**Status codes:** 200 · 400 · 401 · 403 · 404

## Success example

**Success:** finish the running run R3; the server computes the duration.

```bash
curl -s -X PATCH \
  -H "Authorization: Bearer $WRITE" \
  -H 'Content-Type: application/json' \
  -d '{"status": "Success",
      "endTimeUtc": "2026-11-03T08:10:00.000Z",
      "message": "Cleanup finished"}' \
  http://localhost:8181/api/v1/runs/33333333-3333-4333-8333-333333333333
```

**Response: 200 OK**

```json
{
  "data": {
    "runId": "33333333-3333-4333-8333-333333333333",
    "scriptId": 2,
    "scriptName": "Test-CleanupTemp",
    "startTimeUtc": "2026-11-03T08:00:00.000Z",
    "endTimeUtc": "2026-11-03T08:10:00.000Z",
    "status": "Success",
    "durationMs": 600000,
    "computerName": "PC42",
    "userName": "svc-desk",
    "scriptVersion": "2.0.0",
    "description": null,
    "powerShellVersion": null,
    "psEdition": null,
    "processId": null,
    "correlationId": "cccccccc-cccc-4ccc-8ccc-cccccccccccc",
    "parentRunId": null,
    "parameters": null,
    "gitCommit": null,
    "scriptPath": null,
    "message": "Cleanup finished"
  }
}
```

## Failure example

**Failure:** "Done" is not a valid final status.

```bash
curl -s -X PATCH \
  -H "Authorization: Bearer $WRITE" \
  -H 'Content-Type: application/json' \
  -d '{"status": "Done", "endTimeUtc": "2026-11-03T08:10:00.000Z"}' \
  http://localhost:8181/api/v1/runs/33333333-3333-4333-8333-333333333333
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
