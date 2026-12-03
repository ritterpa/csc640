---
title: Testing and Automation
weight: 6
---

## The idea

The course's third tool rule is automation: let machines repeat work, because they do it "faster and more reliably than humans" ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 42). Its table pairs each tool with the problem it solves. Two rows are this page (p. 43):

- **Automated tests** solve "bugs that come back after a change".
- **Docker and Bash scripts** solve "'it works on my machine' and manual setup steps".

Tests are also where quality gets **measured and verified**: a criterion is written down, a test records what actually happened on every change, and the result is compared with the criterion (p. 30). Without the test, a quality attribute is only a claim.

The course adds a warning that applies to every tool on this page: automation helps, but "a team can use Agile, CI/CD, React, and AI, and still ship insecure, slow, or unusable software" (p. 44). A test checks only what it asserts.

## The evidence: one test suite, two stages (HW4)

The center of HW4 is [`acceptance.sh`](https://github.com/ritterpa/csc640/blob/main/code/tests/acceptance.sh): 74 tests, written with curl and jq, that check every response's status code and content. Both stages run the **same 74 tests, unchanged**; only the address and credentials differ, as the course asks ([`csc640_assignments.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/2%20csc640_assignments.pdf), p. 15).

| Kind of test | How many | What it proves |
|---|---:|---|
| Success | 21 | Each endpoint returns the right data in the right shape |
| Failure and validation | 25 | Bad input, missing records, and wrong methods get the right status and error code |
| Missing token | 12 | Every protected endpoint rejects a request with no token |
| Invalid token | 12 | Every protected endpoint rejects a forged or malformed token |
| Expired token | 1 | An old token stops working |
| Wrong scope | 3 | A read-only token cannot write |

Three design choices make the suite trustworthy:

- **It starts from known data.** Every run resets the database from [`seed.sql`](https://github.com/ritterpa/csc640/blob/main/code/tests/seed.sql), so a test never passes or fails because of what the last run left behind.
- **Its exit code means one thing.** 0 means all passed, 1 means a test failed, and 2 means the setup itself is broken (for example, MySQL not running). A broken setup is never reported as a failing test.
- **The tests came first.** The contract and test cases were written before the code ([Process](../process/)), with the rule that "a failing test is fixed in the code, never by weakening the test" ([`acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md)).

**Unit tests** check the small pieces of Stage 2 on their own: 70 tests (69 of mine plus Laravel's example test) in [8 files](https://github.com/ritterpa/csc640/tree/main/code/stage2/src/tests/Unit), for example "a scope must match a whole word", "validate turns the first failure into a 400", and "rejects invalid values with a 400", run once per bad value such as an impossible date ([results](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-unit-2026-11-29-133130.txt)). They run in under a second and need no database, so they point to the broken piece faster than an acceptance test can.

## The evidence: one command for everything (HW4)

Stage 1's original setup was a list of manual steps with `sudo`: install packages, run [`setup-database.sh`](https://github.com/ritterpa/csc640/blob/main/code/database/setup-database.sh), run [`setup-nginx.sh`](https://github.com/ritterpa/csc640/blob/main/code/nginx/setup-nginx.sh). With Docker Compose, two scripts replace all of it:

- [`setup.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/setup.sh) creates the secrets file if it is missing, builds and starts MySQL and both stages, and waits until they are healthy.
- [`test.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/test.sh) runs `setup.sh`, restarts Stage 2 with the current code, runs the unit tests, and then the 74 acceptance tests against each stage. `--save` writes the output to [`code/results/`](https://github.com/ritterpa/csc640/tree/main/code/results).

The database runs in memory, so every start is a clean database loaded from the schema file. Each saved result names the exact commit it ran on (for example, `Code version: stage2-1-g4ace33a` in the [latest Stage 1 results](https://github.com/ritterpa/csc640/blob/main/code/results/stage1-docker-2026-11-29-133132.txt)). There are 39 saved results files. Each is recorded in the Results table of [`acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md), except Stage 1's two milestone runs, which are linked from the [Stage 1 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW4_plan_stage1.md).

What this changed most was **how often I tested**. When testing both stages took one command and no `sudo`, I ran it after every refactor, and each of the ten SOLID fixes became its own verified commit ([Design](../design/)).

## The evidence: what the tests missed (HW4)

All 73 tests passed on both stages while a bug sat in both: an empty JSON object `{}` sent to the API came back as `[]`. No test asserted that a free-form field came back exactly as sent, so no test could fail.

It was found by a different check: during the SOLID refactors, every response was captured before and after each change and compared byte for byte ([`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md), "Bug Found Along the Way"). The fix added test E08-S2, which fails against the old code, so that bug can no longer come back unnoticed. The suite grew from 73 to 74 tests.

## The evidence: testing by hand (HW3)

HW3 had no automated tests. Each of the three Todo apps was checked by clicking through F1–F5 in a browser ([HW3 rubric](https://github.com/ritterpa/640hw3/blob/main/HW3_rubric.md)). The only automated checks were the TypeScript compiler in `strict` mode, which rejects some bugs before the app runs ([Languages and frameworks](../languages/)), and a linter in the React version. Clicking through five behaviors is fast for one version. Repeating it for three versions, and again after every change, is exactly the repetitive work the course says to give to a machine.

## Tradeoffs and limitations

- **The suite proves only what it asserts.** The `{}` bug passed 73 tests. Untested behavior is not covered: there are no load, concurrency, or performance tests, and no security scan ([Quality attributes](../attributes/)).
- **Continuous integration is not set up.** GitHub Actions builds and publishes this site, but it does not run the tests ([`hugo.yml`](https://github.com/ritterpa/csc640/blob/main/.github/workflows/hugo.yml)). Tests run when I run them. The course calls automatic build-and-test on every change a key practice ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), p. 57), and this project stops short of it.
- **Recording results is still manual.** `--save` writes the file, but adding it to the Results table is done by hand. `acceptance.md` also keeps a copy of `acceptance.sh` in its appendix. It matches the script today, but nothing keeps it that way.
- **No unit tests touch the database.** The schema comes from a SQL file, with no Laravel migrations to build a test database from, so database-backed code (`StartRun`, the reports, the controllers) is tested only through the acceptance tests.
- **The byte-for-byte comparison cannot be rerun.** It found the most important bug, but no comparison script was committed.
- **Tests cost time to write and to keep.** The 74 tests took longer to write than any single endpoint, and the contract change for E08-S2 had to be applied to both stages.

## My take

The 74 tests were the most valuable thing I wrote in HW4, and the `{}` bug is why I trust them less blindly than I did. They let me rebuild the whole API in a new framework and refactor it ten times without fear. But they passed while a real bug sat in both stages, because nobody had asked them the right question. A green test run means "nothing we asked about broke", not "nothing broke". When you find a bug, the fix is not done until a test exists that would have caught it. And when the setup takes one command, you will actually run the tests; when it takes ten, you won't.
