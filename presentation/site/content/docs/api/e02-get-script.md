---
title: "E02 Get a script"
weight: 3
---

`GET /api/v1/scripts/{scriptId}`

One script with its run counts and most recent run.

**Authentication:** Bearer token, `read` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Path | `scriptId` | Positive integer |

**Output:** The script fields, plus `totalExecutions`, `successfulExecutions`, `failedExecutions`, `cancelledExecutions`, `runningExecutions`, and `latestRun` (or null).

**Status codes:** 200 · 400 (not an integer) · 401 · 404

## Success example

**Success:** script 1, with its run counts.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/scripts/1
```

**Response: 200 OK**

```json
{
  "data": {
    "scriptId": 1,
    "scriptName": "Test-BackupServers",
    "description": "Nightly server backup",
    "team": "Infrastructure",
    "owner": "ops-team",
    "repository": "https://github.com/example/backup",
    "createdDateUtc": "2026-11-28T18:54:42.674Z",
    "modifiedDateUtc": "2026-11-28T18:54:42.674Z",
    "totalExecutions": 2,
    "successfulExecutions": 1,
    "failedExecutions": 1,
    "cancelledExecutions": 0,
    "runningExecutions": 0,
    "latestRun": {
      "runId": "22222222-2222-4222-8222-222222222222",
      "startTimeUtc": "2026-11-02T08:00:00.000Z",
      "endTimeUtc": "2026-11-02T08:01:00.000Z",
      "status": "Failed"
    }
  }
}
```

## Failure example

**Failure:** a script ID that does not exist.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/scripts/999
```

**Response: 404 Not Found**

```json
{
  "error": {
    "code": "NOT_FOUND",
    "message": "Script 999 was not found."
  }
}
```
