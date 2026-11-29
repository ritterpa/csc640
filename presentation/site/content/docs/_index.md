---
title: Tutorial
weight: 1
---

IT Operations runs many PowerShell scripts that log their runs, log entries, exceptions, and metrics to MySQL. This API serves that data as JSON, so people and tools no longer need to query SQL directly.

- **13 endpoints:** 1 login, 9 reads, and 3 writes (start a run, finish a run, add a log entry).
- **Bearer tokens:** every endpoint except login requires one.
- **Data:** create, read, and update. There is no delete: run logs are an append-only audit trail.

## Two stages, one API

The same API is built twice, and both builds pass the same 74 acceptance tests unchanged:

| | Stage 1 | Stage 2 |
|---|---|---|
| Technology | Raw PHP, PDO, and stored procedures | Laravel 13 and Eloquent (no raw SQL) |
| Served by | PHP's built-in server in Docker (recommended), or NGINX and PHP-FPM | `php artisan serve` in Docker (recommended), or started by [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh) |
| Base URL | `http://localhost:8180` | `http://localhost:8181` |
| Code | [`code/stage1`](https://github.com/ritterpa/csc640/tree/main/code/stage1) (tag [`stage1`](https://github.com/ritterpa/csc640/tree/stage1)) | [`code/stage2`](https://github.com/ritterpa/csc640/tree/main/code/stage2) |

For what Laravel and Docker automated, what stayed manual, and what they cost, see the [`Stage 1 vs. Stage 2 comparison`](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md).

This tutorial is adapted from the [`Stage 1 tutorial`](https://github.com/ritterpa/csc640/blob/main/presentation/stage1-tutorial.md). Its examples use Stage 2 on port 8181. Every request works the same way on Stage 1 at port 8180.

## How to use this tutorial

{{% steps %}}

### Set it up

[`Setup`](setup) starts both stages with Docker (recommended), or Stage 2 alone with [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh).

### Run the tests

[`Testing`](testing) runs the 74 acceptance tests and shows where the saved results are.

### Learn the API

[`API`](api) covers the conventions, authentication, and errors, then gives every endpoint a page with a real success and failure example.

### See how Stage 2 is built

[`Stage 2 architecture`](architecture) follows a request through the Laravel code.

{{% /steps %}}
