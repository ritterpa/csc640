---
title: Design
weight: 5
---

## The idea

Process manages complexity over time. **Design manages it in the code's structure.** The course's version: break the system into small pieces (modules), connect them through small connections (interfaces), and let each module hide its details from the others ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), pp. 60–62, citing Parnas's information hiding, 1972). Then a bug has one place to look, and a feature has one place to go (p. 63).

The course is careful about what this buys: "Good design does not make change free; it limits the impact of change" ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 41). SOLID is the set of rules this project used to judge that (p. 47).

A claim like "I used SOLID" is easy to make and hard to check. The course asks for a chain instead: **requirement → affected code → unaffected code → design principle → regression tests still pass** ([`csc640_assignments.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/2%20csc640_assignments.pdf), p. 18). This page uses that chain.

## The evidence: one job per layer (HW4)

Every request to Stage 2 passes through the same layers, and each layer owns exactly one kind of answer. That is why the contract's order of checks (405 → 401 → 403 → 400 → 404) holds on every endpoint without any endpoint checking it itself:

| Layer | Its one job | Answers with | Where |
|---|---|---|---|
| Router | Is this a real path and method? | 405 | [`routes/api.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/routes/api.php) |
| `auth:jwt` guard | Is the token valid? | 401 | [`JwtTokens.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/JwtTokens.php), registered in [`AppServiceProvider.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Providers/AppServiceProvider.php) |
| `scope:` middleware | May this token read, or write? | 403 | [`RequireScope.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Http/Middleware/RequireScope.php) |
| Controller, first half | Is the input valid? | 400 | [`ApiInput.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/ApiInput.php), [`DateInput.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/DateInput.php) |
| Controller, second half | Does the run or script exist? | 404 | [`Controllers/`](https://github.com/ritterpa/csc640/tree/main/code/stage2/src/app/Http/Controllers) |
| Models and the `StartRun` action | Read and write the data, and keep the "start a run" rule | (data) | [`Models/`](https://github.com/ritterpa/csc640/tree/main/code/stage2/src/app/Models), [`StartRun.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Actions/StartRun.php) |
| Resources | Shape the JSON (camelCase keys, timestamps) | 200, 201 | [`Resources/`](https://github.com/ritterpa/csc640/tree/main/code/stage2/src/app/Http/Resources) |
| `ApiError` | Turn any error into the one error format | all errors | [`ApiError.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/ApiError.php) |

The read endpoints and the write endpoints are two route groups. Authentication and scope are attached to the group, not to each endpoint, so a new endpoint added to a group cannot forget them.

Stage 1 has the same layers, written by hand: the route table in `public/index.php`, then `Router`, the controllers, and PDO. Because the layers matched, Stage 2 could be built and checked one layer at a time against the same tests.

## The evidence: a design change, traced (HW4)

Late in Stage 2, comparing responses showed a bug in **both** stages: an empty JSON object `{}` sent in a free-form field came back as `[]` ([`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md), "Bug Found Along the Way"). Here is the fix, commit [`4f3aefd`](https://github.com/ritterpa/csc640/commit/4f3aefd), as the course's chain:

| Step | In this change |
|---|---|
| **Requirement** | Free-form JSON fields (`parameters` on a run, `jsonData` on a log entry) are stored and returned exactly as sent |
| **Affected code** | Stage 2: one new method in the input helper ([`ApiInput::jsonValue`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/ApiInput.php)), one changed line in the output helper ([`Format::json`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/Format.php)), and one line in each of the two controllers that accept these fields. Stage 1: the same shape (`Request.php`, `Format.php`, `Validator.php`, and one line in each of the same two controllers) |
| **Unaffected code** | No route, guard, middleware, model, or Resource changed, and neither did `StartRun`. The four Resources that return these fields picked up the fix without being edited, because they all decode through `Format::json` |
| **Design principle** | Single responsibility: all request input goes through one helper, and all stored JSON goes out through one formatter. The bug had one cause, so the fix had one place to go, in each stage |
| **Regression tests** | New test E08-S2 sends empty, nested, and number-keyed objects and checks they come back unchanged; it fails against the old code. The suite went from 73 to 74 tests, and both stages pass all 74 ([Stage 1](https://github.com/ritterpa/csc640/blob/main/code/results/stage1-docker-2026-11-29-133132.txt), [Stage 2](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-docker-2026-11-29-133135.txt)) |

A smaller example: serving the front-end web pages from Stage 2 (commit [`4ace33a`](https://github.com/ritterpa/csc640/commit/4ace33a)) touched only the web route ([`routes/web.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/routes/web.php)) and the startup scripts. Not one file of the API changed, and all 74 tests still passed.

## The evidence: reviewing the design against SOLID (HW4)

After Stage 2 worked, I reviewed its code against the five SOLID principles ([`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md), "SOLID Review"). The review found 15 items. **Ten were fixed**, each in its own commit, each checked by all acceptance tests and, from the third fix on, by comparing every response byte for byte before and after. **Five were left as they are, each with a written reason.** Two examples:

- **Fixed (#6, open/closed):** adding a run status used to mean editing three places. Now the per-status counts are built from the `RunStatus` enum ([`RunStatus.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Enums/RunStatus.php)), so a new status is one new enum case in the code (commit [`54792f9`](https://github.com/ritterpa/csc640/commit/54792f9)).
- **Left as is (#14, dependency inversion):** controllers query Eloquent models directly instead of going through repository interfaces. That is how Laravel is meant to be used, and the one place where the logic mattered, "start a run", already moved into `StartRun` (#1).

A second, shorter review led to two more fixes: the execution summary's calculations moved out of `ReportController` into [`ExecutionSummary`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Reports/ExecutionSummary.php) (commit [`4ad8879`](https://github.com/ritterpa/csc640/commit/4ad8879)), and date ranges became a typed [`DateRange`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/DateRange.php) instead of an array (commit [`c1a5544`](https://github.com/ritterpa/csc640/commit/c1a5544)).

## The evidence: security decided by design (HW4)

Some quality attributes are easier to get from the structure than from careful code:

- **No DELETE, by design.** Run logs are an audit trail, so the API is append-only. There is no DELETE route, and the database accounts cannot delete either: Stage 2's account has `SELECT, INSERT, UPDATE`, and Stage 1's has `SELECT, EXECUTE`, because it writes only through stored procedures ([`02-app-user.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/db-init/02-app-user.sh)). A bug in the application cannot delete what the database will not let it delete.
- **Login does not reveal which usernames exist.** For an unknown username, the password is still checked against a dummy hash, so the response takes the same time as a wrong password ([`AuthController.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Http/Controllers/AuthController.php)).

## The evidence: a module that moved unchanged (HW3)

In HW3, the TypeScript version keeps the todo logic (add, toggle, delete, clear completed) as pure functions that take a list and return a new one, separate from the code that touches the page ([`app.ts`](https://github.com/ritterpa/640hw3/blob/main/typescript-todo/src/app.ts)). Because that boundary was clean, the React version could reuse the logic as its own module, [`todos.ts`](https://github.com/ritterpa/640hw3/blob/main/react-todo/src/todos.ts), unchanged apart from `export`. Only the UI was rewritten. That is information hiding at small scale: the logic did not know how it would be displayed, so changing the display did not touch it.

## Tradeoffs and limitations

- **More files, more lines.** Stage 2's own code is 1,831 lines against Stage 1's 1,498 ([`comparison.md`](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md)). The SOLID fixes split it into more small classes (Resources, enums, an action), and each one is a file a new team member has to find.
- **Some principles were bent on purpose.** `ApiInput`, `DateInput`, and `Format` stay static helpers, and controllers call Eloquent directly. Following SOLID strictly there would add interfaces with one implementation each, which the course's KISS rule argues against ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 48).
- **The review was mine, with AI help.** Claude Code analyzed the code against SOLID and wrote the fixes I chose (README, AI Assistance). I decided what to fix and what to leave, but no other person reviewed the design.
- **The byte-for-byte comparisons cannot be rerun.** The before-and-after captures were made during the refactors, but no comparison script was committed. The acceptance tests can be rerun; that extra check cannot.
- **Nothing measures the design.** No coupling or complexity metric was tracked. The evidence is the traced changes, not a number.

## My take

I used to think of design as something you draw before coding. In HW4 it showed up as the answer to one question: when something changes, how many files do you have to open? For the `{}` bug the answer was four small edits in Stage 2 and five in Stage 1, and I could list every file that did *not* change. That list is the real evidence of a good design, more than any diagram. When you add code to this project, ask which layer owns the job, and put it there. If no layer owns it, that is a design decision to discuss, not a place to improvise.
