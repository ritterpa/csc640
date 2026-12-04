---
marp: true
size: 4:3
paginate: true
title: Building Quality Software
style: |
  section { font-size: 22px; padding: 44px 52px; }
  h1 { font-size: 40px; }
  h2 { font-size: 30px; margin-bottom: 12px; }
  table { font-size: 17px; }
  pre { font-size: 14px; line-height: 1.32; margin: 6px 0 10px; }
  p { margin: 6px 0; }
  li { margin: 2px 0; }
  section.lead h1 { font-size: 44px; }
  section.dense { font-size: 19px; }
  section.dense table { font-size: 15px; }
  section.dense td, section.dense th { padding: 4px 8px; }
  .ref { font-size: 15px; color: #555; }
---

<!-- _class: lead -->
<!-- _paginate: skip -->

# Building Quality Software

## What two CSC 640 projects taught me, for a new team member

Paul Ritter · CSC 640 · HW5 · December 2026

Report: [`ritterpa.github.io/csc640/quality/`](https://ritterpa.github.io/csc640/quality/)
Source: [`github.com/ritterpa/csc640`](https://github.com/ritterpa/csc640)

---

## The evidence: the same work, done twice

- **HW3** ([`ritterpa/640hw3`](https://github.com/ritterpa/640hw3)): one Todo app built three times, in JavaScript, then TypeScript, then React with TypeScript.
- **HW4** ([`ritterpa/csc640`](https://github.com/ritterpa/csc640)): one REST API with 13 endpoints, built twice, in raw PHP (Stage 1) and in Laravel (Stage 2). Both pass the **same 74 acceptance tests, unchanged**.

Doing the same work at two levels of abstraction shows what a higher-level tool actually changes, and what it costs.

**My definition:** quality software **does what was agreed, keeps doing it, and can be changed without fear.**

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/">Building Quality Software</a></p>

---

## One idea behind everything: complexity is the enemy

Software engineering is "managing complexity to deliver useful, maintainable software" (`csc640_story_telling.pdf`, p. 4). The course names five ways to keep it under control (p. 29):

| Mechanism | What it manages | Covered in |
|---|---|---|
| Specify quality early | What "good" means, agreed before building | Quality attributes |
| Learn early | Unknowns, found while they are cheap | Process |
| Process | Complexity over time | Process |
| Design | Complexity in the code's structure | Design |
| Automation | Repetitive work, done by machines | HW3, HW4, Testing, Automation |

Quality is what is left when complexity is kept under control.

---

<!-- _class: dense -->

## Quality is several attributes, and each needs evidence

**Specified** (a criterion) → **measured** (on every change) → **verified** (it matches). An attribute nobody measures is a hope (`csc640_story_telling.pdf`, p. 30).

| Attribute | Measured and verified by | Not covered |
|---|---|---|
| Correctness | 74 acceptance tests, 74/74 pass in both stages | HW3 checked by hand only |
| Reliability | 25 failure and validation tests; "start a run" in one transaction | No load or concurrency tests |
| Security | 28 token and scope tests; no DELETE; least-privilege DB accounts | No rate limit on login, no scan |
| Maintainability | SOLID review: 15 items, 10 fixed; 70 unit tests | No metric tracked over time |
| Portability | One command builds and tests everything in Docker | `run.sh` can drift to a newer Laravel |
| Performance | **Not specified, not measured** | Everything |

**Lesson:** ask which attributes the team actually measures. The ones nobody measures are where the surprises come from.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/attributes/">Quality attributes</a></p>

---

## Two kinds of complexity

Brooks ("No Silver Bullet", 1986) split complexity in two. My plain names:

- **From the problem:** every correct solution has it, in any language. HW4: who may read or write, the order of checks, the "start a run" rule. HW3: a blank todo is rejected, ids stay unique.
- **From how we build it:** the language, libraries, setup. HW4: Stage 1's hand-written router and 176-line validator, `sudo` setup steps. HW3: keeping the page in sync with the array by hand.

**A better tool can only remove the second kind.** The "start a run" rule is a stored procedure in Stage 1 and `StartRun.php` in Stage 2. The language changed; the rule did not get simpler.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/complexity/">Complexity</a></p>

---

<!-- _class: dense -->

## HW3: the compiler takes over facts I had to remember

| Version | Lines | What the tool took over |
|---|---:|---|
| JavaScript | 105 | Memory, garbage collection |
| TypeScript (`strict`) | 146 | Possible `null`s must be handled; `readonly` todos can't be changed in place |
| React + TypeScript | 208 | Keeping the page in sync with the state; one component per job |

JavaScript: `closest(".todo-item").dataset.id` throws when `closest` returns `null`, but only when someone clicks there. Strict TypeScript will not compile until the `null` case is handled:

```ts
function findTodoId(element: Element): number | null {
  const item = element.closest<HTMLLIElement>("li.todo-item");
  if (item === null || item.dataset.id === undefined) return null;
  return Number(item.dataset.id);
}
```

**The code got longer at every step.** A higher-level tool means fewer facts to keep in your head, not less code.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/languages/">Languages and frameworks</a></p>

---

<!-- _class: dense -->

## HW4: what Laravel took over, and what it cost

| Concern | Stage 1: by hand | Stage 2: Laravel |
|---|---|---|
| Routing | `Router.php` + route table | `routes/api.php`, auth and scopes on route groups |
| Validation | `Validator.php`, 176 lines | Laravel's validator via `ApiInput::validate` |
| Database | PDO and stored procedures | Eloquent, no raw SQL |
| Setup | Two `sudo` scripts | One command: `code/docker/setup.sh` |

**Proof the behavior did not change:** the same 74 tests pass unchanged on both stages.

**The cost: defaults that conflict with your contract**, some of them silently. Validation returned 422 (contract: 400), invalid JSON was read as an empty body, and a rejected token redirected to a missing login page (a 500). The acceptance tests exposed each one.

Stage 2 is still **longer**: 1,831 lines against 1,498 ([`comparison.md`](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md)).

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/languages/">Languages and frameworks</a></p>

---

## Process: write down "done" before building

"Write checkable criteria first, then build to pass them" (`csc640_assignments.pdf`, p. 13). The git history shows the order:

| Date | Commit | What |
|---|---|---|
| Nov 7 | [`1bd0cbf`](https://github.com/ritterpa/csc640/commit/1bd0cbf) | The API contract and every test case, 514 lines |
| Nov 8 | [`9989508`](https://github.com/ritterpa/csc640/commit/9989508) | First code: plumbing and the login controller |
| Nov 9 | [`5fbb910`](https://github.com/ritterpa/csc640/commit/5fbb910) | `acceptance.sh`, before the other 12 endpoints |

The rule: "a failing test is fixed in the code, never by weakening the test." So Stage 2, a full rebuild in a new framework, had a **finish line before its first line of code**.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/process/">Process</a></p>

---

## Process: small steps, real dates, no surprises

- **Every milestone had a planned date and an actual date.** All 7 HW4 milestones finished on or before their planned dates.
- **A small first milestone found the unknowns early.** Stage 2's first milestone was only login and four read endpoints. Both of Stage 2's surprises came up there: Sanctum's tokens would fail two tests, and a rejected token caused a 500.
- **Changes were recorded, not hidden.** The plan got a "Changes from the Plan" slide when the Docker work went differently.
- **Self-grading linked every score to evidence.** A score with nothing to link to meant the work was not done.

**Cost:** 514 lines of contract before any code is a slow first week, and early finishes show slack in the plan, not accurate estimates.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/process/">Process</a></p>

---

<!-- _class: dense -->

## Design: one job per layer

Every request passes through the same layers, and each layer owns one kind of answer. So the contract's order of checks holds on every endpoint without any endpoint checking it.

| Layer | Its one job | Answers |
|---|---|---|
| Router | Real path and method? | 405 |
| `auth:jwt` guard | Valid token? | 401 |
| `scope:` middleware | May this token read, or write? | 403 |
| Controller | Valid input? Then: does it exist? | 400, then 404 |
| Models and `StartRun` | Data, and the "start a run" rule | — |
| Resources | Shape the JSON | 200, 201 |
| `ApiError` | Every error in one format | all errors |

Auth and scope are attached to **route groups**, so a new endpoint cannot forget them.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/design/">Design</a></p>

---

<!-- _class: dense -->

## Design: one change, traced

"Good design does not make change free; it limits the impact of change" (`csc640_story_telling.pdf`, p. 41). The fix for the `{}` → `[]` bug, commit [`4f3aefd`](https://github.com/ritterpa/csc640/commit/4f3aefd):

| Step | In this change |
|---|---|
| Requirement | Free-form JSON fields come back exactly as sent |
| Affected code | 4 files in Stage 2 (input helper, output helper, two controllers), 5 in Stage 1 |
| Unaffected code | No route, guard, middleware, model, Resource, or `StartRun` |
| Principle | Single responsibility: one way in, one way out |
| Regression tests | New test E08-S2 fails on the old code; 74/74 pass on both stages |

**The list of files that did *not* change is the real evidence of a good design.**

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/design/">Design</a></p>

---

## Design: reviewed, and secure by structure

**SOLID review of Stage 2:** 15 items. **10 fixed**, each its own commit, each verified by every test. **5 left as is, each with a written reason.**
- Fixed: adding a run status meant editing three places; now it is one enum case ([`54792f9`](https://github.com/ritterpa/csc640/commit/54792f9)).
- Left: controllers use Eloquent directly. That is how Laravel is meant to be used, and interfaces with one implementation each would go against KISS.

**Security by design, not by careful code:**
- No DELETE route, and the database accounts cannot delete either. A bug cannot delete what the database will not let it delete.
- Login checks a dummy hash for unknown users, so it does not reveal which usernames exist.

**HW3:** pure todo logic moved from TypeScript to React unchanged, apart from `export`.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/design/">Design</a></p>

---

<!-- _class: dense -->

## Testing: one suite, two stages

[`acceptance.sh`](https://github.com/ritterpa/csc640/blob/main/code/tests/acceptance.sh): 74 tests in curl and jq, the same for both stages.

| Kind | How many |
|---|---:|
| Success | 21 |
| Failure and validation | 25 |
| Missing token / invalid token | 12 / 12 |
| Expired token / wrong scope | 1 / 3 |

- **Starts from known data:** every run resets the database from `seed.sql`.
- **Exit code means one thing:** 0 passed, 1 a test failed, 2 the setup is broken.
- **70 unit tests** for Stage 2's small pieces: no database, under a second.

HW3 had no automated tests: F1–F5 were clicked through by hand, three times.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/testing-automation/">Testing and automation</a></p>

---

## Automation: one command, so you actually run it

- [`setup.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/setup.sh): creates the secrets, builds MySQL and both stages, waits until healthy.
- [`test.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/test.sh): unit tests, then 74 acceptance tests against each stage. `--save` writes a results file that names the exact commit.

The database runs in memory, so every start is clean. **39 saved results files**, from Nov 17 to Nov 29.

What changed most was **how often I tested**. With one command and no `sudo`, I ran everything after every refactor, so each of the ten SOLID fixes became its own verified commit.

When the setup takes one command, you will run the tests. When it takes ten, you won't.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/testing-automation/">Testing and automation</a></p>

---

## What the tests missed

All **73 tests passed on both stages** while a bug sat in both: an empty JSON object `{}` came back as `[]`. No test asked whether a free-form field came back exactly as sent.

It was found by a different check: every response was captured before and after each refactor and compared byte for byte.

The fix added test **E08-S2**, which fails against the old code. The suite went from 73 to 74.

- A green test run means "nothing we asked about broke", not "nothing broke".
- A bug fix is not done until a test exists that would have caught it.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/testing-automation/">Testing and automation</a></p>

---

<!-- _class: dense -->

## Tradeoffs: every practice had a cost

| Practice | What it bought | What it cost |
|---|---|---|
| Contract first | A finish line for two builds | A slow first week |
| TypeScript, React | Bugs rejected at compile time; components | A build step, longer code, more to learn |
| Laravel | Conventions; less plumbing to trust | Defaults to override; a dependency that changes |
| SOLID fixes | One place for each change | More files to find; some rules bent for KISS |
| No DELETE, least privilege | A trustworthy audit trail | A mistaken entry needs an administrator |
| 74 tests | Safe rebuild and ten safe refactors | More time than any single endpoint |

"A solution that looks simple can move complexity somewhere else" (`csc640_story_telling.pdf`, p. 48). A tool is worth it only when it removes more complexity than it brings.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/evidence/">Evidence and limitations</a></p>

---

<!-- _class: dense -->

## Evidence summary

| Claim | Result |
|---|---|
| Both stages meet the same contract | 74 passed, 0 failed in each ([Stage 1](https://github.com/ritterpa/csc640/blob/main/code/results/stage1-docker-2026-11-29-133132.txt), [Stage 2](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-docker-2026-11-29-133135.txt)) |
| Stage 2's small pieces work on their own | 70 unit tests passed ([results](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-unit-2026-11-29-133130.txt)) |
| Protected endpoints need a valid token and scope | All 28 token and scope tests pass in both stages |
| A late bug was fixed in both stages | [`4f3aefd`](https://github.com/ritterpa/csc640/commit/4f3aefd); E08-S2 fails on the old code |
| The design was reviewed and improved | 15 items, 10 fixed ([`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md)) |
| The contract came before the code | [`1bd0cbf`](https://github.com/ritterpa/csc640/commit/1bd0cbf) (Nov 7) before [`9989508`](https://github.com/ritterpa/csc640/commit/9989508) (Nov 8) |
| Milestones were planned and met | All 7 HW4 milestones on or before their dates ([Stage 2 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW4_plan_stage2.md)) |

Every claim in the report links to evidence like this.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/evidence/">Evidence and limitations</a></p>

---

## What the evidence does not show

- **Never measured:** performance, load and concurrency, complexity metrics, usability with real users.
- **Security gaps:** no rate limit on login, no security scan.
- **Test gaps:** tests prove only what they assert; no unit tests touch the database; HW3 was tested by hand.
- **Automation gaps:** no CI runs the tests; results are recorded by hand.
- **Limits of the evidence:** Stage 2 was written second, against existing tests, so the framework's effect can't be separated from doing it twice. One person, not a team. Every self-grade is a full score, checked by others, not by me. The SOLID review was mine, with AI help.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/evidence/">Evidence and limitations</a></p>

---

## Checklist for a new team member

1. **Find the written definition of "done".** If there is none, write ten checkable lines before you change anything.
2. **Ask which quality attributes are measured.** Don't claim the ones that aren't.
3. **Sort the hard parts:** from the problem, or from how we build it? Only the second kind is a tool problem.
4. **Check a framework's defaults against your contract** before you rely on them.
5. **Put new code in the layer that owns the job.** If no layer owns it, discuss it first.
6. **Run the tests after every change.** Running tests should be automated as part of the repository update.
7. **When you fix a bug, add the test that would have caught it.** A bug isn't fixed until you have evidence of the fact.
8. **Put a real date on every plan,** and record what changed and why. Accurate estimation is crucial to meeting deadlines, and is also one of the hardest skills to master.

<p class="ref">Report: <a href="https://ritterpa.github.io/csc640/quality/checklist/">Checklist</a></p>

---

<!-- _class: dense -->

## Sources and AI assistance

**Course material** (`nkuase/csc640`, cited by PDF page):
- [`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), [`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), [`csc640_assignments.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/2%20csc640_assignments.pdf), [`todo-app.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/2%20High%20level%20languages%20-%20Todo%20app/todo-app.pdf)
- ASE 230 ([`nkuase/ase230`](https://github.com/nkuase/ase230)): the basis for HW4's PHP, Laravel, Docker, and Hugo work

**Other sources:** F. Brooks, "No Silver Bullet" (1986); ISO/IEC 25010 quality model; D. Parnas, information hiding (1972), as cited in the course.

**AI assistance:** Claude Code (Anthropic) helped draft the report pages and these slides, check numbers and links against the repositories, and, in HW4, analyze the code against SOLID and write the fixes I chose. I chose the structure and decided what to fix and what to leave. Details: [Sources and AI assistance](https://ritterpa.github.io/csc640/quality/sources/) and the README's [AI Assistance](https://github.com/ritterpa/csc640#ai-assistance).

**Full report:** [`ritterpa.github.io/csc640/quality/`](https://ritterpa.github.io/csc640/quality/)
