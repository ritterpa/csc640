---
title: Testing
weight: 3
---

The acceptance tests in [`code/tests/acceptance.sh`](https://github.com/ritterpa/csc640/blob/main/code/tests/acceptance.sh) are the shared contract: the same 74 tests run unchanged against both stages. They use curl and jq, check every response's status code and content, and cover a success and a failure case for each endpoint. Every protected endpoint is also tested with a missing token and an invalid token, plus an expired token and a token without the needed scope where those apply.

Before testing, the runner resets the database to the seed data in [`code/tests/seed.sql`](https://github.com/ritterpa/csc640/blob/main/code/tests/seed.sql), so use a development database. It exits with code 0 when every test passes, 1 when any test fails, and 2 when a setup problem (such as MySQL not running) stops the run.

## Docker

```bash
./code/docker/test.sh                # both stages
./code/docker/test.sh --stage 2      # Stage 2 only
./code/docker/test.sh --save         # also save code/results/stage<N>-docker-<date>.txt
```

[`test.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/test.sh) runs [`setup.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/setup.sh) first, so it builds and starts the stack if needed. It then restarts Stage 2 so the container serves the current code. Expect `74 passed, 0 failed` for each stage.

## Without Docker

With [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh) running in one terminal, run this in a second one:

```bash
./code/tests/acceptance.sh --stage 2 | tee code/results/stage2-$(date +%F).txt
```

The first lines of the output name the stage, its address, and the code version (Git commit) tested.

## Results

Every run is saved in [`code/results/`](https://github.com/ritterpa/csc640/tree/main/code/results) and recorded in the Results table of [`plan/acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md#6-results). The latest runs, side by side:

| Stage | How it ran | Result | Output |
|---|---|---|---|
| Stage 1 | Docker | 74 passed, 0 failed | [`stage1-docker-2026-11-28.txt`](https://github.com/ritterpa/csc640/blob/main/code/results/stage1-docker-2026-11-28.txt) |
| Stage 2 | Docker | 74 passed, 0 failed | [`stage2-docker-2026-11-28.txt`](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-docker-2026-11-28.txt) |
| Stage 2 | [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh) | 74 passed, 0 failed | [`stage2-2026-11-28.txt`](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-2026-11-28.txt) |

{{< callout type="info" >}}
This site is published by GitHub Actions, but that does not run the API tests. The results above come from running the tests against the API on a development machine.
{{< /callout >}}
