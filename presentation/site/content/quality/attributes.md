---
title: Quality Attributes
weight: 1
---

## The idea

"Quality" is not one property. The ISO/IEC 25010 quality model splits it into attributes: functional suitability, reliability, performance efficiency, usability, security, compatibility, portability, and maintainability ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), pp. 19–20). A product can be strong in one and weak in another. A fast API that leaks data is not quality software. Neither is a secure one nobody can change.

The course puts **maintainability** first, meaning how easy it is to fix bugs and add features, because complexity attacks it first: "when maintainability collapses, the other attributes (reliability, security, ...) usually follow" ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), pp. 21–22).

An attribute only helps a team when it is turned into something checkable. The course's three steps are: **specified** (a criterion), **measured** (an observation, recorded on every change), and **verified** (the observation matches the criterion) ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 30). An attribute that is never specified or measured is a hope, not a property.

## The attributes in my projects

The table shows, for each attribute, why it mattered, how it was specified, and how it was measured. The last column is the honest one: where nothing was measured, it says so.

| Attribute | Why it matters here | Specified as | Measured and verified by | Not covered |
|---|---|---|---|---|
| **Functional suitability** (correctness) | IT Operations uses the API to see whether scripts ran and failed; a wrong count is a wrong decision | The contract in [`acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md): fields, status codes, and error format for all 13 endpoints. HW3: the five Todo behaviors F1–F5 | 74 executable acceptance tests, run against both stages: 74 of 74 pass in each ([Stage 1](https://github.com/ritterpa/csc640/blob/main/code/results/stage1-docker-2026-11-29-133132.txt), [Stage 2](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-docker-2026-11-29-133135.txt)) | HW3's F1–F5 were checked by hand only |
| **Reliability** | A logging API that fails loses the record of what scripts did | Every error under `/api/*` returns the same JSON error shape; "start a run" is all or nothing | 25 failure and validation tests check the error code and status, not only the success path; `StartRun` runs in a transaction with a row lock ([`StartRun.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Actions/StartRun.php)) | No load, concurrency, or long-running tests |
| **Security** | Run logs are an audit trail: they must not be read by strangers or edited after the fact | Bearer tokens on every endpoint except login; `read` and `write` scopes; no DELETE endpoint; least-privilege database accounts | 12 missing-token, 12 invalid-token, 1 expired-token, and 3 wrong-scope tests. Database grants: Stage 2 gets `SELECT, INSERT, UPDATE` only, Stage 1 `SELECT, EXECUTE` ([`02-app-user.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/db-init/02-app-user.sh)) | No rate limiting on login; no security scan or penetration test |
| **Maintainability** | The API was rebuilt once already (Stage 2), and the scripts it logs keep changing | One shared contract; SOLID as the design rule; small classes with one job | A SOLID review of Stage 2 found 15 items; 10 were fixed, each verified by all acceptance tests and, from the third on, byte-for-byte response comparison ([`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md)). 70 unit tests ([results](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-unit-2026-11-29-133130.txt)). HW3: strict TypeScript, React components | No metric (complexity, coupling) was tracked over time |
| **Usability** (for the developers who call the API) | An API is a user interface for programmers | camelCase JSON keys, ISO 8601 UTC timestamps, one error format, clear status codes | Field names and formats are checked by the acceptance tests; the [tutorial](../../docs/) gives every endpoint a real example. HW3: an empty or blank todo is rejected | No study with real users; HW3's accessibility was not tested |
| **Portability** (and reproducibility) | "It works on my machine" is not a delivery | Both stages and MySQL start with one command on any machine with Docker | `./code/docker/test.sh` rebuilds the stack from scratch and runs every test; the saved results name the commit they ran on | `run.sh` installs the newest Laravel 13, so a fresh non-Docker install can drift |
| **Performance efficiency** | Reports aggregate many runs | Not specified | Not measured | Everything: no response-time target or test exists |

## Tradeoffs and limitations

- **Measuring costs effort, so I chose.** The 74 tests cost more time to write than any single endpoint did, but they were what made a full rebuild in Stage 2, ten refactors, and a Docker migration safe. Performance was never specified because the data set is small; a real deployment would need a target first.
- **Passing tests prove only what they test.** The course's own warning applies: passing them "is evidence that the tested behavior is preserved; untested behavior is" not covered ([`csc640_assignments.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/2%20csc640_assignments.pdf), p. 15). The "Not covered" column is the list of what my evidence does not prove.
- **Attributes pull against each other.** The least-privilege accounts and the missing DELETE endpoint make the API safer and the audit trail trustworthy, but they also mean a mistaken entry cannot be removed through the API; it has to be fixed by an administrator.

## My take

<!-- My take: draft. Revise in my own words. -->
Before this course I would have described quality as "code that is easy to extend and maintain". Writing the table above changed that: the useful question is *how do you know?* For correctness and security I can point to a test that would fail if the attribute broke. For performance I cannot, so I should not claim it. When you join a project, ask which attributes the team actually measures; the ones nobody measures are where the surprises will come from.
