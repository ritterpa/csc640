---
title: Testing
weight: 3
---

The acceptance tests in [`code/tests/acceptance.sh`](https://github.com/ritterpa/csc640/blob/main/code/tests/acceptance.sh) are the shared contract: the same 74 tests run unchanged against both stages. They use curl and jq, check every response's status code and content, and cover a success and a failure case for each endpoint. Every protected endpoint is also tested with a missing token and an invalid token, plus an expired token and a token without the needed scope where those apply.

Before testing, the runner resets the database to the seed data in [`code/tests/seed.sql`](https://github.com/ritterpa/csc640/blob/main/code/tests/seed.sql), so use a development database. It exits with code 0 when every test passes, 1 when any test fails, and 2 when a setup problem (such as MySQL not running) stops the run.

## Docker (recommended)

```bash
./code/docker/test.sh                # both stages
./code/docker/test.sh --stage 2      # Stage 2 only
./code/docker/test.sh --save         # also save code/results/stage<N>-docker-<date>.txt
                                     # and code/results/stage2-unit-<date>.txt
```

[`test.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/test.sh) runs [`setup.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/setup.sh) first, so it builds and starts the stack if needed. It then restarts Stage 2 so the container serves the current code, runs the Stage 2 unit tests (below) when Stage 2 is tested, and then the acceptance tests. Expect `74 passed, 0 failed` for each stage.

## Without Docker

With [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh) running in one terminal, run this in a second one:

```bash
./code/tests/acceptance.sh --stage 2 | tee code/results/stage2-$(date +%F).txt
```

The first lines of the output name the stage, its address, and the code version (Git commit) tested.

## Unit tests (Stage 2)

Stage 2 also has PHPUnit unit tests in [`code/stage2/src/tests/Unit/`](https://github.com/ritterpa/csc640/tree/main/code/stage2/src/tests/Unit). They test the helpers on their own, without a server or database: strict date parsing and the rule that a date-only `to` includes the whole day, timestamps and JSON values in Stage 1's format (an empty object stays `{}`), the JWT checks (expired, wrong secret, `alg: none`, missing claims), the error envelope, input validation, and the scope check.

```bash
docker compose exec -T app php artisan test --testsuite=Unit       # in Docker
cd code/stage2/api && php artisan test --testsuite=Unit            # without Docker, after run.sh
```

The code that needs the database (starting and finishing runs, the reports, the controllers) is covered by the acceptance tests.

## Results

Every run is saved in [`code/results/`](https://github.com/ritterpa/csc640/tree/main/code/results) and recorded in the Results table of [`plan/acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md#6-results). The latest runs, side by side:

| Stage | How it ran | Result | Output |
|---|---|---|---|
| Stage 1 | Docker | 74 passed, 0 failed | [`stage1-docker-2026-11-29-125804.txt`](https://github.com/ritterpa/csc640/blob/main/code/results/stage1-docker-2026-11-29-125804.txt) |
| Stage 2 | Docker | 74 passed, 0 failed | [`stage2-docker-2026-11-29-125807.txt`](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-docker-2026-11-29-125807.txt) |
| Stage 2 | Docker, unit tests | 70 passed | [`stage2-unit-2026-11-29-125801.txt`](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-unit-2026-11-29-125801.txt) |
| Stage 2 | [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh) | 74 passed, 0 failed | [`stage2-2026-11-28.txt`](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-2026-11-28.txt) |

{{< callout type="info" >}}
This site is published by GitHub Actions, but that does not run the API tests. The results above come from running the tests against the API on a development machine.
{{< /callout >}}
