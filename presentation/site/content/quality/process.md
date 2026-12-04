---
title: Process
weight: 4
---

## The idea

Design manages complexity in the code's structure. **Process manages it over time.** The course's version is short: "Instead of building everything at once, we build little by little with feedback", so each small delivery reduces the risk from unknown unknowns ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), pp. 36–37). Three practices from the course carry most of the weight:

1. **Define "done" before building.** "Write checkable criteria first, then build to pass them" ([`csc640_assignments.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/2%20csc640_assignments.pdf), p. 13). This is how a quality attribute becomes something you can check (see [Quality attributes](../attributes/)).
2. **Learn early.** Unknown unknowns "reveal themselves when we make something", so make something small first ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), p. 43).
3. **Keep the plan honest.** "The plan is not a promise never to change; it is a shared picture that we update as we learn" ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 38). The team rule behind it is **No Surprises**: disclose risks early, and communicate changes as soon as you know them (p. 50).

## The evidence: the contract came first (HW4)

The git history shows the order:

| Date | What was committed | Commit |
|---|---|---|
| Nov 7, 2026 | [`acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md): the API contract and every test case, 514 lines | [`1bd0cbf`](https://github.com/ritterpa/csc640/commit/1bd0cbf) |
| Nov 8 | The first Stage 1 code: the plumbing (router, validator, JWT) and the login controller | [`9989508`](https://github.com/ritterpa/csc640/commit/9989508) |
| Nov 9 | [`acceptance.sh`](https://github.com/ritterpa/csc640/blob/main/code/tests/acceptance.sh), the runnable tests, before the controllers for the other 12 endpoints (Nov 9–10) | [`5fbb910`](https://github.com/ritterpa/csc640/commit/5fbb910) |

The contract starts with one rule: "a failing test is fixed in the code, never by weakening the test." It paid off three times:

- **Stage 1** was built endpoint by endpoint until the tests passed.
- **Stage 2** was a full rebuild in a different framework, and it had a finish line before its first line of code: the same tests, unchanged.
- **Every refactor after that** had a safety check that took one command to run.

The contract changed once. The `{}` bug added test E08-S2 to the suite, which went from 73 to 74 tests. Following the course rule for an approved change, the new test was applied to **both** stages ([`csc640_assignments.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/2%20csc640_assignments.pdf), p. 15; [`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md)).

## The evidence: milestones with planned and actual dates

Every milestone was written down with a planned date before the work started, and with the actual date when it finished ([Stage 1 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW4_plan_stage1.md), [Stage 2 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW4_plan_stage2.md), [HW5 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW5_plan.md)):

| Milestone | Planned | Actual |
|---|---|---|
| Stage 1, M1: login, token check, E00–E04 | Nov 14 | Nov 10 |
| Stage 1, M2: all 13 endpoints | Nov 18 | Nov 18 |
| Stage 1, M3: README and evaluation | Nov 21 | Nov 21 |
| Stage 2, M1: Laravel foundation and JWT login | Nov 25 | Nov 25 |
| Stage 2, M2: all 13 endpoints in Laravel | Dec 2 | Nov 27 |
| Stage 2, M3: Docker | Dec 5 | Nov 27 |
| Stage 2, M4: Hugo site, comparison, tag | Dec 8 | Nov 29 |
| HW5, M1: this section and the quality attributes page | Dec 2 | Dec 2 |
| HW5, M2: complexity, languages, process | Dec 3 | Dec 3 |
| HW5, M3: design, testing, evidence | Dec 5 | Dec 3 |
| HW5, M4: the presentation | Dec 6 | Dec 4 |
| HW5, M5: checklist, sources, final review | Dec 7 | Dec 4 |

**Small first milestones found the unknowns early.** Stage 2's first milestone covered only login and four read endpoints (E00–E04), and that is where both of Stage 2's surprises came up:

- Laravel Sanctum's tokens would fail two existing tests, so I kept Stage 1's JWT contract instead.
- A rejected token redirected to a login page that does not exist, which caused a 500 error.

Both were found and fixed in the first milestone, before any of the other eight endpoints depended on them ([Stage 2 plan, Milestone 1](https://github.com/ritterpa/csc640/blob/main/plan/HW4_plan_stage2.md)).

**Changes were recorded, not hidden.** When Docker work went differently from the plan, the plan got a "Changes from the Plan" slide. It covers three changes: [`test.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/test.sh) replaced a container option in the test runner, Stage 1 was added to the Docker stack, and the suite gained a 74th test. Early finishes have a reason written next to them, such as the Thanksgiving-break buffer for Stage 2 Milestone 2.

**Each step was small and checked.** Each of the ten SOLID refactors was its own commit with its own saved test results ([`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md); Results table in [`acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md)). If one had broken something, the failing commit would have been obvious.

## The evidence: grading myself against evidence

Both HW4 stages were self-graded with an evaluation in which every score links to its evidence: a commit, a results file, or a page ([`stage1_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage1_evaluation.md), [`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md)). Writing them was a process step in its own right. When a score had nothing to link to, the work was not done yet. HW3 used the same kind of self-graded rubric ([`HW3_rubric.md`](https://github.com/ritterpa/640hw3/blob/main/HW3_rubric.md)).

## Tradeoffs and limitations

- **This was one person, not a team.** The course lists human factors (communication and coordination) as one of the three main sources of difficulty ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 11). My projects barely tested that. "No Surprises" was practiced with a written plan, not with teammates.
- **Early finishes mean my estimates were loose.** Four Stage 2 milestones finished on time or up to nine days early. That shows the plan had slack, not that it was accurate. An accurate plan finishes near its dates.
- **Some evidence was recorded after the fact.** Stage 1's milestone results were produced on Nov 17 by re-running the tests against the milestone commits ([Stage 1 plan](https://github.com/ritterpa/csc640/blob/main/plan/HW4_plan_stage1.md)). Re-running against the exact commit is valid evidence, but recording results continuously only started later, with Stage 2.
- **HW3's history does not show its process.** All three Todo versions were committed on the same day, Nov 29, 2026 ([commits](https://github.com/ritterpa/640hw3/commits/main)), so the repository cannot show that they were built one after another.
- **Self-grades are not independent.** Every self-grade above is a full score: 100 out of 100 for each HW4 stage, and 200 out of 200 for HW3. The links make each score checkable, but the check is done by peer reviewers and the instructor, not by me.
- **Writing the contract first cost time up front.** 514 lines of contract before any code is slow at the start, and the first week had little visible progress to show for it.

## My take

The order of the first three commits mattered more than any tool I used later. Because "done" was written down before Stage 1 existed, Stage 2 was not a rewrite I had to trust. It was a rewrite with a finish line. If you join a project that has no written definition of done, write one before you change anything: even ten checkable lines are enough to tell whether your change broke something. And put a real date on every plan you make. A date you miss teaches you more than "as soon as possible" ever will.
