---
title: "E04 Get a run"
weight: 5
---

`GET /api/v1/runs/{runId}`

One run with all its details.

**Authentication:** Bearer token, `read` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Path | `runId` | GUID |

**Output:** The run summary fields, plus `scriptVersion`, `description`, `powerShellVersion`, `psEdition`, `processId`, `correlationId`, `parentRunId`, `parameters`, `gitCommit`, `scriptPath`, `message`.

**Status codes:** 200 · 400 (not a GUID) · 401 · 404

## Success example

**Success:** the successful run R1.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/runs/11111111-1111-4111-8111-111111111111
```

**Response: 200 OK**

```json
{
  "data": {
    "runId": "11111111-1111-4111-8111-111111111111",
    "scriptId": 1,
    "scriptName": "Test-BackupServers",
    "startTimeUtc": "2026-11-01T08:00:00.000Z",
    "endTimeUtc": "2026-11-01T08:05:00.000Z",
    "status": "Success",
    "durationMs": 300000,
    "computerName": "SRV01",
    "userName": "svc-ops",
    "scriptVersion": "1.0.0",
    "description": null,
    "powerShellVersion": null,
    "psEdition": null,
    "processId": null,
    "correlationId": "cccccccc-cccc-4ccc-8ccc-cccccccccccc",
    "parentRunId": null,
    "parameters": null,
    "gitCommit": null,
    "scriptPath": null,
    "message": "Backup complete"
  }
}
```

## Failure example

**Failure:** a run ID that is not a GUID.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/runs/not-a-guid
```

**Response: 400 Bad Request**

```json
{
  "error": {
    "code": "BAD_REQUEST",
    "message": "runId must be a GUID."
  }
}
```
