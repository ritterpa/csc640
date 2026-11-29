---
title: Stage 2 architecture
weight: 5
---

Stage 2 rebuilds Stage 1's API in Laravel with the same contract. This page follows a request through the code in [`code/stage2/src`](https://github.com/ritterpa/csc640/tree/main/code/stage2/src). For each part, it gives the Stage 1 part it replaces.

## Only the project's own files are committed

The Docker image (or [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh), without Docker) creates a fresh Laravel project, then copies [`code/stage2/src/`](https://github.com/ritterpa/csc640/tree/main/code/stage2/src) over it. The repository therefore holds only the files written for this project, such as routes, controllers, models, and support classes, and none of Laravel's generated skeleton or `vendor/`.

```text
code/stage2/src/
  routes/api.php            the 13 routes, grouped by scope
  app/
    Http/Controllers/       validate input, query models, return Resources
    Http/Middleware/        RequireScope (scope:read, scope:write)
    Http/Resources/         the JSON shape of every response
    Models/                 Eloquent models over the existing tables
    Actions/StartRun.php    the "start a run" rule
    Reports/                ExecutionSummary
    Enums/                  RunStatus, LogLevel
    Support/                JwtTokens, ApiError, ApiInput, DateInput, Format
    Providers/              AppServiceProvider (registers the jwt guard)
  bootstrap/app.php         API error rendering
  config/jwt.php            token settings
```

## A request, step by step

{{% steps %}}

### Routing

[`routes/api.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/routes/api.php) puts every endpoint under `/api/v1`. Login is public. The other routes sit in two groups, one with the middleware `auth:jwt` and `scope:read`, the other with `auth:jwt` and `scope:write`. A wrong method on a known path returns 405 before anything else runs.

*Stage 1:* the route table in [`public/index.php`](https://github.com/ritterpa/csc640/blob/main/code/stage1/public/index.php) and [`Router.php`](https://github.com/ritterpa/csc640/blob/main/code/stage1/src/Router.php).

### Authentication (401)

`auth:jwt` is a custom stateless guard, registered in `AppServiceProvider` with `Auth::viaRequest` and backed by `Support/JwtTokens`. It checks the HS256 signature and expiry of the bearer token. It is deliberately not Sanctum: Sanctum's database tokens would fail two of Stage 1's token tests, while this guard accepts exactly the same tokens as Stage 1.

*Stage 1:* [`Auth.php`](https://github.com/ritterpa/csc640/blob/main/code/stage1/src/Auth.php) and [`Jwt.php`](https://github.com/ritterpa/csc640/blob/main/code/stage1/src/Jwt.php).

### Scope (403)

[`RequireScope`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Http/Middleware/RequireScope.php) checks that the token's scope includes `read` or `write`.

### Input (400)

Controllers validate input **before** looking anything up, so a bad ID returns 400 even if the run doesn't exist. `Support/ApiInput` wraps Laravel's validator so failures return Stage 1's 400 instead of Laravel's default 422. It also parses JSON bodies itself, because Laravel silently treats invalid JSON as an empty body.

*Stage 1:* [`Validator.php`](https://github.com/ritterpa/csc640/blob/main/code/stage1/src/Validator.php).

### Data (404)

Eloquent models map Laravel onto the existing schema's PascalCase tables, for example `Run` onto `ScriptRun`, with a GUID key. Relationships cover a run's log entries, exceptions, and metrics, and a shared `withinDates()` query scope applies the from/to filters. Starting a run is the one multi-step write. It lives in [`Actions/StartRun`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Actions/StartRun.php) and runs in a transaction, ported from Stage 1's stored procedure. Stage 2 has no raw SQL. Its MySQL account can only SELECT, INSERT, and UPDATE.

*Stage 1:* PDO prepared statements and stored procedures.

### Response

[`Http/Resources`](https://github.com/ritterpa/csc640/tree/main/code/stage2/src/app/Http/Resources) build every JSON body with camelCase keys. Timestamps go through `Support/Format` as ISO 8601 UTC with milliseconds. Every error under `/api/*` goes through `Support/ApiError`, hooked in [`bootstrap/app.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/bootstrap/app.php), which returns the same `{"error": {"code", "message"}}` envelope as Stage 1.

*Stage 1:* [`Response.php`](https://github.com/ritterpa/csc640/blob/main/code/stage1/src/Response.php) and [`Format.php`](https://github.com/ritterpa/csc640/blob/main/code/stage1/src/Format.php).

{{% /steps %}}

## Design review

The Stage 2 code was reviewed against the SOLID principles. The fixes, and the findings that were left as they are and why, are in [`plan/stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md). Every fix passed all 74 acceptance tests.
