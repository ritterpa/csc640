---
title: "E09 Run exceptions"
weight: 10
---

`GET /api/v1/runs/{runId}/exceptions`

Exceptions captured during a run. A run with none returns an empty array.

**Authentication:** Bearer token, `read` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Path | `runId` | GUID |

**Output:** Array: `exceptionId`, `runId`, `timestampUtc`, `exceptionType`, `message`, `stackTrace`, `scriptStackTrace`, `fullyQualifiedErrorId`, `category`, `invocationInfo`, `jsonData`.

**Status codes:** 200 · 400 · 401 · 404

## Success example

**Success:** the failed run R2 has one exception.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/runs/22222222-2222-4222-8222-222222222222/exceptions
```

**Response: 200 OK**

```json
{
  "data": [
    {
      "exceptionId": 1,
      "runId": "22222222-2222-4222-8222-222222222222",
      "timestampUtc": "2026-11-02T08:00:59.000Z",
      "exceptionType": "System.IO.IOException",
      "message": "There is not enough space on the disk.",
      "stackTrace": null,
      "scriptStackTrace": null,
      "fullyQualifiedErrorId": null,
      "category": null,
      "invocationInfo": null,
      "jsonData": null
    }
  ]
}
```

## Failure example

**Failure:** a token that is not a valid JWT.

```bash
curl -s \
  -H "Authorization: Bearer not.a.jwt" \
  http://localhost:8181/api/v1/runs/22222222-2222-4222-8222-222222222222/exceptions
```

**Response: 401 Unauthorized**

```json
{
  "error": {
    "code": "UNAUTHORIZED",
    "message": "A valid bearer token is required."
  }
}
```
