---
title: API
weight: 4
---

The full request and response contract is in [`plan/acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md). This section explains it with real examples.

## Conventions

- **Success responses** use `{"data": ...}`. Lists that page add `"pagination": {"page", "limit", "total"}`.
- **Errors** use `{"error": {"code": "...", "message": "..."}}`.
- **Field names** are camelCase (`runId`, `startTimeUtc`, `durationMs`).
- **Timestamps** are ISO 8601 UTC with milliseconds, for example `2026-11-01T08:00:00.000Z`.
- **IDs:** runs use GUIDs; scripts use integers.
- **Sorting:** scripts by ID, runs newest first, and logs, exceptions, and metrics oldest first.

## Authentication

1. **Log in** with [`POST /api/v1/auth/login`](e00-login) to get a token (valid for 1 hour).
2. **Send it** on every other request as `Authorization: Bearer <token>`.

| Scope | Can use |
|---|---|
| `read` | All 9 read endpoints |
| `read write` | Reads, plus start a run, finish a run, and add a log entry |

Tokens are HS256 JWTs. Stage 2 keeps Stage 1's token format with a custom Laravel guard instead of Sanctum, so the same token tests apply to both stages. Accounts are created by an administrator (there is no registration endpoint). The examples use two test accounts and save their tokens in shell variables:

```bash
READ=$(curl -s -X POST http://localhost:8181/api/v1/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"username":"reader","password":"ReaderPass123!"}' | jq -r .data.token)
WRITE=$(curl -s -X POST http://localhost:8181/api/v1/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"username":"writer","password":"WriterPass123!"}' | jq -r .data.token)
```

## Errors

| Status | `error.code` | When |
|---:|---|---|
| 400 | `BAD_REQUEST` | Invalid JSON, a missing required field, or an invalid value, ID, or query parameter |
| 401 | `UNAUTHORIZED` | Missing, malformed, badly signed, or expired token; failed login |
| 403 | `FORBIDDEN` | Valid token without the needed scope (a read token on a write endpoint) |
| 404 | `NOT_FOUND` | The script or run does not exist |
| 405 | `METHOD_NOT_ALLOWED` | The method is not supported on that path |
| 500 | `INTERNAL_ERROR` | Unexpected server error (details are logged, not returned) |

The server checks in this order: method (405), token (401), scope (403), input (400), and then existence (404). A request with a bad token is rejected before its input is even read.

{{< callout type="info" >}}
The status and `error.code` are the contract, and both stages return the same ones. The `message` text can differ: Stage 2 uses Laravel's validation messages, such as "The selected status is invalid.", where Stage 1 has its own wording.
{{< /callout >}}

## The example data

The examples use the seed data from [`code/tests/seed.sql`](https://github.com/ritterpa/csc640/blob/main/code/tests/seed.sql), the same data the acceptance tests use:

| Name | Run ID | What it is |
|---|---|---|
| R1 | `11111111-1111-4111-8111-111111111111` | Successful backup run: 3 log entries, 2 metrics |
| R2 | `22222222-2222-4222-8222-222222222222` | Failed backup run: 2 log entries, 1 exception |
| R3 | `33333333-3333-4333-8333-333333333333` | Cleanup run, still running |

Scripts: 1 = Test-BackupServers (team Infrastructure), 2 = Test-CleanupTemp (team Desktop).

The responses were captured from Stage 2 in Docker right after loading this data. The read examples ran first and the write examples (E05, E06, E08) last, as in the acceptance tests. If you run the writes first, later counts such as the E11 totals will differ.

## The 13 endpoints

| # | Method | Path | Auth |
|---:|---|---|---|
| [`E00`](e00-login) | POST | `/api/v1/auth/login` | Public |
| [`E01`](e01-list-scripts) | GET | `/api/v1/scripts` | read |
| [`E02`](e02-get-script) | GET | `/api/v1/scripts/{scriptId}` | read |
| [`E03`](e03-list-runs) | GET | `/api/v1/runs` | read |
| [`E04`](e04-get-run) | GET | `/api/v1/runs/{runId}` | read |
| [`E05`](e05-start-run) | POST | `/api/v1/runs` | write |
| [`E06`](e06-finish-run) | PATCH | `/api/v1/runs/{runId}` | write |
| [`E07`](e07-run-logs) | GET | `/api/v1/runs/{runId}/logs` | read |
| [`E08`](e08-add-log) | POST | `/api/v1/runs/{runId}/logs` | write |
| [`E09`](e09-run-exceptions) | GET | `/api/v1/runs/{runId}/exceptions` | read |
| [`E10`](e10-run-metrics) | GET | `/api/v1/runs/{runId}/metrics` | read |
| [`E11`](e11-execution-summary) | GET | `/api/v1/reports/execution-summary` | read |
| [`E12`](e12-failing-scripts) | GET | `/api/v1/reports/failing-scripts` | read |
