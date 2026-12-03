---
title: Complexity
weight: 2
---

## The idea

The course calls complexity *the enemy*. Fred Brooks argued in "No Silver Bullet" (1986) that software "may be more complex for its size than any other human construct", and that complexity "is not an accident of bad programmers; it is an essential property of software" ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), p. 14).

Complexity is not the same as size. The course measures it by **dependencies** (what relies on what), **interactions** (a change in one place breaks another), and **possible states** (logged in, logged out, locked, expired) ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 10). It names two other sources of difficulty next to it: unknown unknowns and human factors (p. 11).

Brooks's paper also splits complexity into two kinds, and that split is the most useful tool I took from it:

- **Complexity from the problem** is in the problem itself. Any correct solution has it, whatever the language or framework. Only understanding the problem better can reduce it.
- **Complexity from how we build it** comes from the language, the libraries, and the setup, or from the lack of them, like a router written by hand because there was no framework. Better tools *can* remove it.

Brooks calls these *essential* and *accidental* complexity. I use plainer names on these pages, because "accidental" sounds like "a mistake", and that is not what he meant.

That is why the history of languages is a history of removing complexity that comes from how we build software. Each step (machine code, assembly, C, JavaScript, TypeScript) hands more low-level detail to a compiler or runtime: "Let the compiler handle complicated low-level details" ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), p. 66). The course's Todo lesson ends on the same point: "High-level languages provide abstraction from low-level details" ([`todo-app.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/2%20High%20level%20languages%20-%20Todo%20app/todo-app.pdf), p. 45). It also explains why no tool is a silver bullet: a tool can remove the complexity that comes from how we build it, but the complexity from the problem is still there.

## The evidence: sorting my projects' complexity

Both projects built the same behavior more than once, so the complexity from the problem stayed fixed while the complexity from how it was built changed with the tools. That makes the two kinds easy to tell apart:

| | From the problem (every version had to solve it) | From how it was built (it changed between versions) |
|---|---|---|
| **HW4** | Who may read and who may write (`read` and `write` scopes). The order of checks: 401 → 403 → 400 → 404 ([`acceptance.md`](https://github.com/ritterpa/csc640/blob/main/plan/acceptance.md)). "Start a run" registers an unknown script and starts the run together or not at all. A date-only `to` filter includes the whole day. Run logs are an audit trail, so there is no DELETE | Stage 1's hand-written plumbing: a router, request parsing, a 176-line validator, a JWT library ([`code/stage1/src`](https://github.com/ritterpa/csc640/tree/main/code/stage1/src)). PHP decodes JSON objects into arrays, which cannot tell `{}` from `[]`: a bug in **both** stages, found late ([`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/main/plan/stage2_evaluation.md), "Bug Found Along the Way"). Laravel defaults that broke the contract (next page). `sudo` setup steps |
| **HW3** | F1–F5. A blank todo is rejected. Ids stay unique. "Clear Completed" removes only completed todos | Keeping the page in sync with the array by hand (`render()` rebuilds the list). `getElementById` can return `null`. React's development mode runs state updaters twice, which would skip ids ([`App.tsx`, line 13](https://github.com/ritterpa/640hw3/blob/main/react-todo/src/App.tsx#L13)) |

The "from the problem" column is the same in every version, and the "from how it was built" column is where the tools made a difference. The "start a run" rule is the clearest HW4 case. In Stage 1 it is a stored procedure, `usp_InfraLogging_StartScriptRun`. In Stage 2 it is [`StartRun.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Actions/StartRun.php), with Eloquent, a transaction, and a row lock. The language changed, but the rule and its transaction did not get any simpler.

## The evidence: one Todo app in three languages (HW3)

HW3 built the same app three times ([`ritterpa/640hw3`](https://github.com/ritterpa/640hw3)). Each step removed some of the complexity from how it was built, which I otherwise had to keep in my head:

| Version | Lines | What I had to remember myself | What the tool took over |
|---|---:|---|---|
| [JavaScript](https://github.com/ritterpa/640hw3/blob/main/javascript-todo/app.js) | 105 | That every `getElementById` found its element. That `closest(".todo-item")` is never `null` ([line 86](https://github.com/ritterpa/640hw3/blob/main/javascript-todo/app.js#L86)). That nothing else holds a todo when [line 24](https://github.com/ritterpa/640hw3/blob/main/javascript-todo/app.js#L24) changes it in place | Memory, garbage collection, array methods |
| [TypeScript](https://github.com/ritterpa/640hw3/blob/main/typescript-todo/src/app.ts) (`strict`) | 146 | Less: the compiler rejects code that ignores a possible `null` | `Todo` fields are `readonly`, so changing one in place no longer compiles. [`findTodoId`](https://github.com/ritterpa/640hw3/blob/main/typescript-todo/src/app.ts#L95) returns `number \| null`, and the compiler makes every caller handle the `null` |
| [React + TypeScript](https://github.com/ritterpa/640hw3/tree/main/react-todo/src) | 208 (7 files) | Only what each component does | React keeps the page in sync with the state, so there is no `render()` to call. The todo logic ([`todos.ts`](https://github.com/ritterpa/640hw3/blob/main/react-todo/src/todos.ts)) moved over from the TypeScript version unchanged, apart from `export` |

Two things in this table surprised me:

- **The code got longer at every step.** 105 → 146 → 208 lines. HW4 did the same: Stage 2 has more lines than Stage 1 ([`comparison.md`](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md)). A higher-level tool does not mean less code. It means fewer facts a person has to keep track of to change the code safely.
- **The tool only checks what you let it check.** The course lesson reads the input element with `as HTMLInputElement`, and the lesson itself warns that `as` "is an assertion, not a runtime check" ([`todo-app.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/2%20High%20level%20languages%20-%20Todo%20app/todo-app.pdf), p. 18). My version uses [`getElement`](https://github.com/ritterpa/640hw3/blob/main/typescript-todo/src/app.ts#L37), which checks the element's type when the page loads and fails with a clear message. With `as`, TypeScript would have trusted me, and a typo in an id would still fail later.

## Tradeoffs and limitations

- **Tools add complexity of their own.** React's double-run updaters and Laravel's 422 responses were not in the problem. They came with the tools, and I had to learn them before I could work around them. The course warns that "a solution that looks simple can move complexity somewhere else" ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 48). A new tool is worth it only when it removes more complexity than it brings.
- **The split between the two kinds is a judgment.** Whether the 401 → 403 → 400 → 404 order comes from the problem (a rule the clients rely on) or from how I built it (a choice I made) depends on whether a client depends on it. I treated it as part of the problem once the tests fixed it.
- **I did not measure complexity.** No cyclomatic complexity, coupling, or change-impact numbers were tracked. Line counts are the only numbers here, and the course says size is not complexity. The evidence is the examples, not a metric.
- **HW3 has no automated tests.** F1–F5 were checked by hand in each version, so nothing shows that the TypeScript version has fewer bugs. What it shows is that some bugs (a missed `null`, an unintended change to a todo) can no longer be written without a compile error.

## My take

In HW3 I wrote that languages evolved "to help programmers manage complexity" by hiding details like memory management ([HW3 rubric, answer 1-2](https://github.com/ritterpa/640hw3/blob/main/HW3_rubric.md)). I still agree, but I would add the other half now: a tool can only hide the complexity that comes from how we build the software, not the complexity that comes from the problem. When you start on a project, sort its hard parts into the two columns above before choosing a tool. If most of the difficulty comes from the problem, like the rules for starting a run, a new framework will not make it easier. Clearer requirements and tests will. If most of it comes from how we build it, like a hand-written router, that is the part a better tool can take away.
