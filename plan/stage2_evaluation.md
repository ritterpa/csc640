---
marp: true
html: true
size: 4:3
paginate: true
style: |
  section.small {
    font-size: 22px;
  }
  section.tiny {
    font-size: 19px;
  }
---


# Stage 2 Evaluation

**Total: 100 points.** Submit in HW4 Part 3.

- **Student:** Paul Ritter
- **Project:** InfraLogging REST API (Option 2)
- **Repository:** [`https://github.com/ritterpa/csc640`](https://github.com/ritterpa/csc640)
- **Submitted version:** tag [`stage2`](https://github.com/ritterpa/csc640/tree/stage2) (Stage 1: tag [`stage1`](https://github.com/ritterpa/csc640/tree/stage1))
- **Documentation site:** [`https://ritterpa.github.io/csc640/`](https://ritterpa.github.io/csc640/)

See `HW4.md` for common requirements and peer review. The criteria below describe Option 2. After the graded sections comes the **SOLID review** of the Stage 2 code.

---

## Self-Grading Rules

Self-score each row and link to evidence. Full credit requires the stated working behavior and evidence. Submit this evaluation first, then complete the assigned peer reviews after the Part deadline. The instructor confirms the final 0–100 score after considering the self-evaluation, peer reviews, and submitted evidence; peer scores are not averaged mechanically.

---

<!-- _class: small -->

## Schedule (20 points)

| Criterion | Points | Earned |
|---|---:|---|
| Milestones in [`HW4_plan_stage2.md`](https://github.com/ritterpa/csc640/blob/stage2/plan/HW4_plan_stage2.md) were completed on or before their planned dates; score = 10 × milestones on time ÷ total milestones | 10 | **10** /10 |
| Plan vs Actual dates were recorded and kept up to date throughout, and changes are explained (master copy in [`plan/`](https://github.com/ritterpa/csc640/tree/stage2/plan), linked from your Canvas progress page) | 10 | **10** /10 |
| **Total** | **20** | **20** /20 |

---

<!-- _class: tiny -->

## Schedule: Evidence

- **Plan:** [`plan/HW4_plan_stage2.md`](https://github.com/ritterpa/csc640/blob/stage2/plan/HW4_plan_stage2.md), linked from my Canvas progress page.
- **Milestone 1** (planned Nov 25, done **Nov 25**): Laravel foundation, [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh), models, and JWT login; **28 of 28** E00–E04 tests pass, commit [`dbf6b18`](https://github.com/ritterpa/csc640/commit/dbf6b18) ([`stage2-milestone1-2026-11-25.txt`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-milestone1-2026-11-25.txt)).
- **Milestone 2** (planned Dec 2, done **Nov 27**): all 13 endpoints; **73 of 73** pass through [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh), commit [`c5b58b1`](https://github.com/ritterpa/csc640/commit/c5b58b1) ([`stage2-milestone2-2026-11-27.txt`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-milestone2-2026-11-27.txt)).
- **Milestone 3** (planned Dec 5, done **Nov 27**): Docker Compose and [`setup.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/setup.sh); **73 of 73** pass in the container, commit [`0ecf6e4`](https://github.com/ritterpa/csc640/commit/0ecf6e4) ([`stage2-docker-2026-11-27.txt`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-docker-2026-11-27.txt)).
- **Milestone 4** (planned Dec 8, done **Nov 29**): Hugo site live on GitHub Pages (commit [`dab54f2`](https://github.com/ritterpa/csc640/commit/dab54f2)), [`comparison.md`](https://github.com/ritterpa/csc640/blob/stage2/presentation/comparison.md) ([`3754c99`](https://github.com/ritterpa/csc640/commit/3754c99)), [`README`](https://github.com/ritterpa/csc640/blob/stage2/README.md) Stage 2 sections ([`d6cee88`](https://github.com/ritterpa/csc640/commit/d6cee88)), this evaluation ([`948f2e5`](https://github.com/ritterpa/csc640/commit/948f2e5)), and the [`stage2`](https://github.com/ritterpa/csc640/tree/stage2) tag.
- **Changes explained:** the plan records why Milestones 2–4 finished early, and a "Changes from the Plan" slide covers [`test.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/test.sh), Stage 1 in Docker, and the 74th test.
- **Steady progress:** over 50 commits from Nov 23 to Nov 29; each refactor has its own commit and saved test results ([`commit history`](https://github.com/ritterpa/csc640/commits/main)).

---

## Implementation and Quality (60 points)

Everything below is evaluated on the application **running**: Laravel through [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh), and Docker through [`setup.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/setup.sh).

---

<!-- _class: small -->

| Criterion | Points | Earned |
|---|---:|---|
| Stage 1 API contract implemented with Laravel routing/controllers | 5 | **5** /5 |
| Eloquent models and appropriate relationships; no raw SQL for application database operations | 5 | **5** /5 |
| Sanctum or equivalent Bearer authentication: authorized access and invalid/missing-token rejection | 5 | **5** /5 |
| Same Stage 1 acceptance assertions run against Laravel, with side-by-side results for both versions | 5 | **5** /5 |

---

<!-- _class: small -->

## Implementation and Quality (cont.)

| Criterion | Points | Earned |
|---|---:|---|
| Adapted shell script with explanation and references | 5 | **5** /5 |
| [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh) starts the Laravel application from documented prerequisites, and the acceptance tests pass against it | 15 | **15** /15 |
| Docker/Compose configuration runs the application and its required services | 10 | **10** /10 |
| [`setup.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/setup.sh) builds and starts the environment, and the acceptance tests pass against the container | 10 | **10** /10 |
| **Total** | **60** | **60** /60 |

---

<!-- _class: tiny -->

## Implementation and Quality: Evidence

- **Contract:** [`routes/api.php`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/src/routes/api.php) maps all 13 endpoints under `/api/v1` to 7 controllers. Responses use API Resources and the same error format, status codes, and order of checks as Stage 1.
- **Eloquent:** 6 models in [`app/Models`](https://github.com/ritterpa/csc640/tree/stage2/code/stage2/src/app/Models) over the existing schema, with `hasMany`/`belongsTo` relationships between scripts, runs, log entries, exceptions, and metrics. There is no raw SQL anywhere in [`code/stage2/src`](https://github.com/ritterpa/csc640/tree/stage2/code/stage2/src), and the app's MySQL account has only SELECT, INSERT, and UPDATE.
- **Bearer authentication:** a stateless JWT guard (`auth:jwt`), equivalent to Sanctum, plus scope middleware. It keeps Stage 1's tokens, since Sanctum's would fail two tests. Each of the 12 protected endpoints passes a valid-token test, a missing-token test (`-TM`), and an invalid-token test (`-TI`), along with expired-token and wrong-scope tests.
- **Same assertions, side by side:** the unchanged [`acceptance.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/tests/acceptance.sh) runs against both stages. Both pass **74 of 74**: [`Stage 1`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage1-docker-2026-11-28.txt) and [`Stage 2`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-docker-2026-11-28.txt), recorded in [`acceptance.md`](https://github.com/ritterpa/csc640/blob/stage2/plan/acceptance.md#6-results).

---

<!-- _class: tiny -->

## Implementation and Quality: Evidence (cont.)

- **Adapted script:** [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh) follows ASE 230's [`run1-5.sh`](https://github.com/nkuase/ase230/blob/main/module2/code/1_Laravel/5.%20Bearer%20Token%20APIs/run1-5.sh). Its header cites the script and slides and explains each change (JWT instead of Sanctum, the existing schema instead of migrations, a least-privilege account, safe reruns).
- **[`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh) works:** the [`README`](https://github.com/ritterpa/csc640/blob/stage2/README.md)'s [`Stage 2 setup`](https://github.com/ritterpa/csc640/blob/stage2/README.md#setup-stage-2-laravel-with-runsh) lists the prerequisites and steps. Following them in the WSL clone on the final code passes **74 of 74** ([`stage2-2026-11-28.txt`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-2026-11-28.txt)).
- **Docker/Compose:** [`docker-compose.yml`](https://github.com/ritterpa/csc640/blob/stage2/docker-compose.yml) runs MySQL 8.4, Stage 1, and the Laravel app, with health checks and per-stage least-privilege accounts. Images are in [`code/docker`](https://github.com/ritterpa/csc640/tree/stage2/code/docker), on PHP 8.5.
- **[`setup.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/setup.sh) works:** [`setup.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/setup.sh) creates the secrets, builds, starts, and waits until all services are healthy. [`test.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/test.sh) runs it and then the tests: **74 of 74** in each stage ([`Stage 2`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-docker-2026-11-28.txt)).

---

<!-- _class: small -->

## Documentation and Publication (20 points)

| Criterion | Points | Earned |
|---|---:|---|
| Hugo tutorial adapted from Stage 1; accurate API, setup/run/test instructions and examples | 10 | **10** /10 |
| Half-page [`comparison.md`](https://github.com/ritterpa/csc640/blob/stage2/presentation/comparison.md): automation benefits, costs, remaining manual work, and links to test results | 5 | **5** /5 |
| GitHub Actions builds and publishes the documentation site to GitHub Pages on push, with working project links | 5 | **5** /5 |
| **Total** | **20** | **20** /20 |

---

<!-- _class: tiny -->

## Documentation and Publication: Evidence

- **Hugo tutorial:** [`https://ritterpa.github.io/csc640/`](https://ritterpa.github.io/csc640/), built from [`presentation/site`](https://github.com/ritterpa/csc640/tree/stage2/presentation/site) with the Hextra theme. It is adapted from the [`Stage 1 tutorial`](https://github.com/ritterpa/csc640/blob/stage2/presentation/stage1-tutorial.md) and has:
  - setup through Docker or [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh), and how to run the tests;
  - conventions, authentication, and errors;
  - a page for each of the 13 endpoints, with a success and a failure example captured from Stage 2;
  - a page on the Stage 2 architecture.
- **Comparison:** [`presentation/comparison.md`](https://github.com/ritterpa/csc640/blob/stage2/presentation/comparison.md) covers what Laravel and Docker automated, what stayed manual, and the benefits and costs, with links to both stages' results.
- **Publication:** [`.github/workflows/hugo.yml`](https://github.com/ritterpa/csc640/blob/stage2/.github/workflows/hugo.yml) builds the site with Hugo and deploys it to GitHub Pages on every push to [`main`](https://github.com/ritterpa/csc640/tree/main). The site links to the repository's code, tests, and results.
- GitHub Pages hosts only the documentation; the test results above come from running the API.

---

<!-- _class: small -->

## Final Checks

- [x] Both runnable stages are preserved and clearly identified in GitHub: [`code/stage1`](https://github.com/ritterpa/csc640/tree/stage2/code/stage1) (tag [`stage1`](https://github.com/ritterpa/csc640/tree/stage1)) and [`code/stage2`](https://github.com/ritterpa/csc640/tree/stage2/code/stage2) (tag [`stage2`](https://github.com/ritterpa/csc640/tree/stage2)).
- [x] My HW1 GitHub repository has [`code/`](https://github.com/ritterpa/csc640/tree/stage2/code) (app, scripts, Docker, tests/results), [`presentation/`](https://github.com/ritterpa/csc640/tree/stage2/presentation) (documentation source and comparison), and [`plan/`](https://github.com/ritterpa/csc640/tree/stage2/plan) (updated Plan vs Actual).
- [x] [`README`](https://github.com/ritterpa/csc640/blob/stage2/README.md), criteria, and test results are in my HW1 GitHub repository; its link is on my HW1 Canvas progress page.
- [x] No secrets are committed (`.env` is git-ignored); required build and configuration files are included.
- [x] Cited reused materials (ASE 230 slides by file and page, in the [`README`](https://github.com/ritterpa/csc640/blob/stage2/README.md)) and AI assistance; I can explain the code, tests, and design.
- [x] I will submit `peer-review.md` (from `peer-review-example.md`) on Canvas (HW4 Part 3 Peer Review).

**Total: 100 /100** (Schedule 20 + Implementation 60 + Documentation 20)

---

<!-- _class: small -->

## SOLID Review: Method

1. **Review.** The Stage 2 code ([`code/stage2/src`](https://github.com/ritterpa/csc640/tree/stage2/code/stage2/src)) was checked against the five SOLID principles. The review found 15 items: 5 for SRP, 3 for OCP, 1 for LSP, 2 for ISP, and 4 for DIP.
2. **Decide.** Each item was either fixed, or left as is with a reason (next slides).
3. **Fix without changing behavior.**
   - **Every fix:** all acceptance tests passed. Results are saved in [`code/results/`](../code/results/) and the Results table of [`acceptance.md`](acceptance.md).
   - **#1 and #2** were tested on Stage 2 through [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh), before the Docker stack existed.
   - **From #3 on:** exact API responses (status, headers, and body) were captured before and after each change and compared byte for byte. Values that change on every run (new IDs, "now" times, tokens) were checked for format instead. Both stages were tested in Docker ([`./code/docker/test.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/test.sh)), and the saved results were run on the committed code.

---

<!-- _class: tiny -->

## SOLID Review: Fixed (1 of 2)

| # | Principle | Problem | Fix | Commit |
|---:|---|---|---|---|
| 1 | SRP | `RunController::store` held the "start a run" business rule | [`app/Actions/StartRun.php`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/src/app/Actions/StartRun.php) | [`761a26e`](https://github.com/ritterpa/csc640/commit/761a26e) |
| 2 | SRP | `RunController::update` computed the run duration | `Run::finish()` | [`d054115`](https://github.com/ritterpa/csc640/commit/d054115) |
| 3 | SRP | Controllers built response arrays by hand | `ScriptDetailResource`, `RunStartedResource`, `FailingScriptResource` | [`b1ea76f`](https://github.com/ritterpa/csc640/commit/b1ea76f) |
| 4 | SRP | Run statuses and log levels were constants in `ApiInput` | `RunStatus` and `LogLevel` enums | [`02da3e2`](https://github.com/ritterpa/csc640/commit/02da3e2) |
| 5 | SRP | JSON encoding was repeated in two places | `Format::jsonText()` | [`2e466ad`](https://github.com/ritterpa/csc640/commit/2e466ad) |
| 6 | OCP | Adding a status meant editing three places | Counts built from `RunStatus::cases()`; `Script::withRunCounts()` | [`54792f9`](https://github.com/ritterpa/csc640/commit/54792f9) |

---

<!-- _class: tiny -->

## SOLID Review: Fixed (2 of 2)

| # | Principle | Problem | Fix | Commit |
|---:|---|---|---|---|
| 7 | OCP | The from/to date filter was copied three times | `FiltersByDateRange` trait: `->withinDates()` | [`60a868a`](https://github.com/ritterpa/csc640/commit/60a868a) |
| 12 | DIP | `AuthController` called static `JwtTokens` and the `Hash` facade | `JwtTokens` instance from the container; `Hasher` injected | [`e16168c`](https://github.com/ritterpa/csc640/commit/e16168c) |
| 13 | DIP | Code read the system clock directly | `CarbonImmutable::now()`, which tests can freeze | [`65195a6`](https://github.com/ritterpa/csc640/commit/65195a6) |
| 15 | DIP | `ApiException` and `ApiError` depended on each other | Removed `ApiError`'s `ApiException` branch, which never ran | [`d224c4e`](https://github.com/ritterpa/csc640/commit/d224c4e) |

Every fix passed all acceptance tests; from #3 on, responses were also shown to be unchanged byte for byte. Results for each are in the Results table of [`acceptance.md`](acceptance.md).

---

<!-- _class: small -->

## SOLID Review: Left As Is (1 of 2)

| # | Principle | Finding | Why it was left |
|---:|---|---|---|
| 8 | OCP | `ApiError::fromThrowable()` is a type switch | It is the one place that maps errors to the Stage 1 format, and its default branch handles new types safely. Per-type handlers would depend on registration order, and a mistake there fails silently. |
| 9 | LSP | (no violation) | Every subclass keeps its parent's contract (`RunResource` is a superset of `RunSummaryResource`). |

---

<!-- _class: small -->

## SOLID Review: Left As Is (2 of 2)

| # | Principle | Finding | Why it was left |
|---:|---|---|---|
| 10 | ISP | `ApiInput` is a set of static helpers | After #4 it is cohesive: every method handles request input. Splitting it would give single-method classes. |
| 11 | ISP | Resources use `@mixin` access to the whole model | This is how Laravel Resources are designed to work. |
| 14 | DIP | Controllers query Eloquent models directly | Idiomatic Laravel. The write logic, where it mattered, moved into `StartRun` (#1). |

#12: `ApiInput`, `DateInput`, and `Format` stay static on purpose; they are pure functions with no state.

---

<!-- _class: small -->

## SOLID Review: Bug Found Along the Way

While checking #5, the before/after comparison showed a bug in **both stages**:

- An empty JSON object `{}` sent in `parameters` or `jsonData` was stored and returned as `[]`, and `{"0":"x"}` as `["x"]`.
- **Cause:** request bodies and stored JSON text were decoded into PHP arrays, which cannot tell objects from lists.
- **Fix:** commit [`4f3aefd`](https://github.com/ritterpa/csc640/commit/4f3aefd). Free-form JSON fields are read with a second decode that keeps objects, and stored JSON is returned as objects. This also fixed Stage 2 returning `{"5":"five","2":"two"}` as a list.
- **New acceptance test E08-S2** sends empty, nested, and number-keyed objects and checks they come back unchanged. That brought the suite from 73 to **74 tests**. Its check rejects the old output and passes against the fixed code in both stages.

To test both stages the same way, Stage 1 was also added to the Docker stack (commit [`8e62c35`](https://github.com/ritterpa/csc640/commit/8e62c35)).

---

<!-- _class: small -->

## SOLID Review: Strengths Kept

These parts already followed SOLID, and the fixes built on them:

- **SRP:** formatting is in Resources, models are thin, and each `Support` class has one job. `DateInput` is plain PHP, so it can be unit tested alone.
- **OCP:** Laravel is extended through its hooks: a custom `jwt` guard, a parameterized `scope:` middleware, and route groups that apply auth to every endpoint in them.
- **LSP:** `RunResource extends RunSummaryResource` adds fields without removing any.
- **DIP:** routes depend on the `auth:jwt` guard, not on the token code, and settings are read through `config()`.

**Result:** all 74 acceptance tests pass in both stages on the final code (commit [`e16168c`](https://github.com/ritterpa/csc640/commit/e16168c); results in [`code/results/`](../code/results/)).
