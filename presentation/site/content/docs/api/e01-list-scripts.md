---
title: "E01 List scripts"
weight: 2
---

`GET /api/v1/scripts`

Lists every registered script, sorted by `scriptId`.

**Authentication:** Bearer token, `read` scope

**Inputs:**

None.

**Output:** Array of scripts: `scriptId`, `scriptName`, `description`, `team`, `owner`, `repository`, `createdDateUtc`, `modifiedDateUtc`.

**Status codes:** 200 · 401

## Success example

**Success:** list the catalog with a reader token.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/scripts
```

**Response: 200 OK**

```json
{
  "data": [
    {
      "scriptId": 1,
      "scriptName": "Test-BackupServers",
      "description": "Nightly server backup",
      "team": "Infrastructure",
      "owner": "ops-team",
      "repository": "https://github.com/example/backup",
      "createdDateUtc": "2026-11-28T18:54:42.674Z",
      "modifiedDateUtc": "2026-11-28T18:54:42.674Z"
    },
    {
      "scriptId": 2,
      "scriptName": "Test-CleanupTemp",
      "description": "Temp folder cleanup",
      "team": "Desktop",
      "owner": "desk-team",
      "repository": null,
      "createdDateUtc": "2026-11-28T18:54:42.674Z",
      "modifiedDateUtc": "2026-11-28T18:54:42.674Z"
    }
  ]
}
```

## Failure example

**Failure:** no Authorization header.

```bash
curl -s \
  http://localhost:8181/api/v1/scripts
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
