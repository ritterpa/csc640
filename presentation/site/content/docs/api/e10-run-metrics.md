---
title: "E10 Run metrics"
weight: 11
---

`GET /api/v1/runs/{runId}/metrics`

Performance metrics recorded during a run.

**Authentication:** Bearer token, `read` scope

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Path | `runId` | GUID |

**Output:** Array: `metricId`, `runId`, `timestampUtc`, `metricName`, `metricValue` (a JSON number), `unit`, `category`, `jsonData`.

**Status codes:** 200 · 400 · 401 · 404

## Success example

**Success:** run R1 recorded two metrics.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/runs/11111111-1111-4111-8111-111111111111/metrics
```

**Response: 200 OK**

```json
{
  "data": [
    {
      "metricId": 1,
      "runId": "11111111-1111-4111-8111-111111111111",
      "timestampUtc": "2026-11-01T08:05:00.000Z",
      "metricName": "FilesCopied",
      "metricValue": 1200,
      "unit": "count",
      "category": null,
      "jsonData": null
    },
    {
      "metricId": 2,
      "runId": "11111111-1111-4111-8111-111111111111",
      "timestampUtc": "2026-11-01T08:05:00.000Z",
      "metricName": "BytesCopied",
      "metricValue": 5368709120,
      "unit": "bytes",
      "category": null,
      "jsonData": null
    }
  ]
}
```

## Failure example

**Failure:** metrics for a run that does not exist.

```bash
curl -s \
  -H "Authorization: Bearer $READ" \
  http://localhost:8181/api/v1/runs/99999999-9999-4999-8999-999999999999/metrics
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
