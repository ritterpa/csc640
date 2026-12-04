---
title: Evidence and Limitations
linkTitle: Evidence
weight: 7
---

Every quality claim in this report should be checkable. This page collects them in one place: the claim, the evidence a reviewer can open, and what that evidence shows. The second half lists everything the evidence does **not** show.

Unless a row says otherwise, the results are from the final runs on Nov 29, 2026, against commit [`4ace33a`](https://github.com/ritterpa/csc640/commit/4ace33a).

## Claims and evidence

### Correctness and verification

| Claim | Evidence | Result |
|---|---|---|
| Both stages meet the same contract | [`acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md) (contract), [`acceptance.sh`](https://github.com/ritterpa/csc640/blob/main/code/tests/acceptance.sh) (74 tests, the same for both stages) | 74 passed, 0 failed in each: [Stage 1](https://github.com/ritterpa/csc640/blob/main/code/results/stage1-docker-2026-11-29-133132.txt), [Stage 2](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-docker-2026-11-29-133135.txt) |
| Stage 2's small pieces work on their own | [Unit tests](https://github.com/ritterpa/csc640/tree/main/code/stage2/src/tests/Unit), 8 files | 70 passed, 165 assertions ([results](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-unit-2026-11-29-133130.txt)) |
| The order of checks (405 → 401 → 403 → 400 → 404) holds | Tests E01-F1 (405), the missing- and invalid-token tests (401), the scope tests (403), the failure tests (400, 404) | All pass in both stages (same results files) |
| A bug found late was fixed in both stages, and cannot come back unnoticed | Commit [`4f3aefd`](https://github.com/ritterpa/csc640/commit/4f3aefd); new test E08-S2 | E08-S2 fails against the old code and passes in both stages; the suite went from 73 to 74 |
| HW3's TypeScript is type-checked strictly | `"strict": true` in [`typescript-todo/tsconfig.json`](https://github.com/ritterpa/640hw3/blob/main/typescript-todo/tsconfig.json) and [`react-todo/tsconfig.app.json`](https://github.com/ritterpa/640hw3/blob/main/react-todo/tsconfig.app.json); a `readonly` `Todo` type | Both compile; no `any` anywhere in the source |
| HW3's three apps all do F1–F5 | [HW3 rubric](https://github.com/ritterpa/640hw3/blob/main/HW3_rubric.md) | Checked by hand and self-graded only (see limitations) |

### Security

| Claim | Evidence | Result |
|---|---|---|
| Every protected endpoint needs a valid token with the right scope | 12 missing-token, 12 invalid-token, 1 expired-token, and 3 wrong-scope tests | All 28 pass in both stages |
| Run logs cannot be deleted | No DELETE route ([`routes/api.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/routes/api.php)); database grants without DELETE ([`02-app-user.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/db-init/02-app-user.sh)) | A DELETE request gets 405 (test E01-F1); the accounts have `SELECT, INSERT, UPDATE` (Stage 2) and `SELECT, EXECUTE` (Stage 1) |
| Login does not reveal which usernames exist | Dummy-hash check for unknown users ([`AuthController.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Http/Controllers/AuthController.php)) | By reading the code; no test measures response times |

### Design and maintainability

| Claim | Evidence | Result |
|---|---|---|
| The Stage 2 design was reviewed and improved | SOLID review in [`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md) | 15 items: 10 fixed (each its own commit), 5 left with reasons; 2 more fixes from a second review ([`4ad8879`](https://github.com/ritterpa/csc640/commit/4ad8879), [`c1a5544`](https://github.com/ritterpa/csc640/commit/c1a5544)) |
| Refactoring did not change behavior | Results for each fix in [`acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md), "Results" | All tests passed after every fix; from the third fix on, responses also matched byte for byte |
| A change stays in its own layer | Commit [`4f3aefd`](https://github.com/ritterpa/csc640/commit/4f3aefd) ([Design](../design/)) | 4 files changed in Stage 2 and 5 in Stage 1; no route, guard, model, or Resource changed |
| Laravel's conflicting defaults were overridden | [`ApiInput.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/ApiInput.php), [`bootstrap/app.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/bootstrap/app.php) | Validation returns 400, not 422; malformed JSON returns 400 (tests E00-F4, E05-F2); a bad token returns 401, not a 500 |
| Higher-level tools did not mean less code | [`comparison.md`](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md); [HW3 sources](https://github.com/ritterpa/640hw3) | Stage 2 has 1,831 lines against Stage 1's 1,498; HW3 went 105 → 146 → 208 lines |

### Process and automation

| Claim | Evidence | Result |
|---|---|---|
| The contract and tests came before the code | Commits [`1bd0cbf`](https://github.com/ritterpa/csc640/commit/1bd0cbf) (Nov 7, contract), [`9989508`](https://github.com/ritterpa/csc640/commit/9989508) (Nov 8, first code), [`5fbb910`](https://github.com/ritterpa/csc640/commit/5fbb910) (Nov 9, tests) | Contract first; runnable tests before 12 of the 13 endpoints |
| Milestones were planned and met | [Stage 1 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW4_plan_stage1.md), [Stage 2 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW4_plan_stage2.md), [HW5 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW5_plan.md) | All 7 HW4 milestones and all 5 HW5 milestones on or before their planned dates |
| Setup and testing are one command each | [`setup.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/setup.sh), [`test.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/test.sh) | Builds both stages and a fresh database, runs all unit and acceptance tests; every saved result names its commit |
| Results were saved with the commit they ran on | [`code/results/`](https://github.com/ritterpa/csc640/tree/main/code/results) | 39 results files, run from Nov 17 to Nov 29. Stage 1's two milestone files are named for Nov 10 and say they were re-run on Nov 17 against those commits |

## Limitations

Each item is explained on the page linked next to it.

**What was never measured**
- Performance: no response-time target or test ([Quality attributes](../attributes/)).
- Load and concurrency: nothing tests many clients at once ([Quality attributes](../attributes/)).
- Complexity and coupling: no metric was tracked; the evidence is examples ([Complexity](../complexity/), [Design](../design/)).
- Usability: no study with real users, and HW3's accessibility was not tested ([Quality attributes](../attributes/)).

**Security gaps**
- No rate limiting on login, and no security scan or penetration test ([Quality attributes](../attributes/)).

**Gaps in the tests**
- The suite proves only what it asserts: the `{}` bug passed all 73 tests that existed then ([Testing and automation](../testing-automation/)).
- No unit tests touch the database; database-backed code is covered only by the acceptance tests ([Testing and automation](../testing-automation/)).
- HW3 had no automated tests; F1–F5 were checked by hand ([Testing and automation](../testing-automation/)).
- The byte-for-byte response comparisons were never committed, so they cannot be rerun ([Design](../design/)).

**Gaps in the automation**
- No continuous integration: GitHub Actions publishes this site but does not run the tests ([Testing and automation](../testing-automation/)).
- Results are added to the Results table by hand, and the appendix copy of `acceptance.sh` is kept in step by hand ([Testing and automation](../testing-automation/)).
- `run.sh` and the Docker image install the newest Laravel 13, so two fresh installs can differ ([Languages and frameworks](../languages/)).

**Limits of the evidence itself**
- Stage 2 was written second, against existing tests, so the framework's effect cannot be separated from the effect of doing it twice ([Languages and frameworks](../languages/)).
- One person, not a team: human factors were barely tested ([Process](../process/)).
- Early milestone finishes show slack in the plan, not accurate estimates ([Process](../process/)).
- Stage 1's milestone results were produced afterwards, by re-running the tests against the milestone commits ([Process](../process/)).
- HW3's git history cannot show the order the three apps were built in ([Process](../process/)).
- Every self-grade is a full score, checked by others rather than by me ([Process](../process/)).
- The SOLID review was mine, with AI help; no other person reviewed the design ([Design](../design/)).
- Stage 2's error messages use Laravel's wording; the status codes and error codes, which the tests check, are identical ([`comparison.md`](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md)).
