---
title: Languages and Frameworks
weight: 3
---

## The idea

The course's rule for tools has two parts: **prefer high-level tools**, and "let machines solve repetitive problems automatically, not humans manually" ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), p. 50). Each tool in my projects was made to remove one specific problem:

- **TypeScript** exists because large JavaScript applications had type errors that showed up only at runtime. Its compiler checks types and emits plain JavaScript (p. 67).
- **React** lets you describe what the UI should look like for a given state and then updates the page itself, so developers stop updating the DOM by hand (pp. 69–70).
- **Laravel** gives raw PHP "abstractions and conventions for routing, database access (ORM), authentication, and validation", but "developers still write the application logic" (p. 71).

The course also says what these tools do *not* do: "a team can use Agile, CI/CD, and React and still ship insecure, slow, or unusable software" (p. 72). A tool removes the complexity that comes from how we build the software, not the complexity from the problem (see [Complexity](../complexity/)); it does not decide what the software should do or check that it does it.

## The evidence: type safety and components (HW3)

**Type safety turns a runtime bug into a compile error.** In the JavaScript version, a todo's id is read from the page like this ([`app.js`, line 86](https://github.com/ritterpa/640hw3/blob/main/javascript-todo/app.js#L86)):

```js
const id = Number(event.target.closest(".todo-item").dataset.id);
```

If the click came from outside a todo, `closest()` returns `null` and the line throws, but only when someone clicks there. With `strict` TypeScript, the same code does not compile until the `null` case is handled, so the version I submitted has to say what happens ([`app.ts`, line 95](https://github.com/ritterpa/640hw3/blob/main/typescript-todo/src/app.ts#L95)):

```ts
function findTodoId(element: Element): number | null {
  const item = element.closest<HTMLLIElement>("li.todo-item");
  if (item === null || item.dataset.id === undefined) {
    return null;
  }
  return Number(item.dataset.id);
}
```

**Components give each part of the UI one job.** The React version has one component per part of the screen: `App` owns the list, `TodoForm` adds, `TodoList` and `TodoItem` display, and `TodoFooter` counts and clears. Each one says exactly what it needs through a typed props interface ([`TodoItem.tsx`](https://github.com/ritterpa/640hw3/blob/main/react-todo/src/TodoItem.tsx)):

```ts
interface TodoItemProps {
  todo: Todo;
  onToggle: (id: number) => void;
  onDelete: (id: number) => void;
}
```

`TodoItem` cannot change the list. It can only report "toggle this id" or "delete this id" up to `App`. To fix a bug in deleting, you look in two places, not the whole file.

## The evidence: Laravel vs. raw PHP (HW4)

HW4 built the same 13 endpoints twice. Stage 1 is raw PHP, and every part of it was written by hand. Stage 2 is Laravel. The table shows what moved into the framework ([Stage 1 code](https://github.com/ritterpa/csc640/tree/main/code/stage1/src), [Stage 2 code](https://github.com/ritterpa/csc640/tree/main/code/stage2/src)):

| Concern | Stage 1: written by hand | Stage 2: Laravel |
|---|---|---|
| Routing | `Router.php` and a route table in `public/index.php` | [`routes/api.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/routes/api.php), with authentication and scopes applied to route groups as middleware |
| Validation | `Validator.php`, 176 lines | Laravel's validator, called through [`ApiInput::validate`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/ApiInput.php) |
| Database | PDO and stored procedures | Eloquent models; no raw SQL in the application code |
| Response shape | Arrays built in each controller | API Resources, one per kind of response |
| Errors | `ApiException` and `Response.php` | Laravel's exception handler, hooked to one function, [`ApiError::fromThrowable`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/ApiError.php) |
| Authentication | `Auth.php` and `Jwt.php` | Still custom: a `jwt` guard plugged into Laravel's `auth` system. Sanctum's tokens would have failed two tests |
| Setup | `setup-database.sh` and `setup-nginx.sh`, with `sudo` | One command: [`code/docker/setup.sh`](https://github.com/ritterpa/csc640/blob/main/code/docker/setup.sh) |

The proof that the framework did not change the behavior is that the **same 74 acceptance tests pass, unchanged, against both stages** ([Stage 1](https://github.com/ritterpa/csc640/blob/main/code/results/stage1-docker-2026-11-29-133132.txt), [Stage 2](https://github.com/ritterpa/csc640/blob/main/code/results/stage2-docker-2026-11-29-133135.txt)).

The biggest gain for a new team member is the conventions. Anyone who knows Laravel knows that routes are in `routes/`, models in `app/Models`, and middleware in `app/Http/Middleware`. In Stage 1 you have to learn my layout first. The course gives this reason too: conventions let "teams share a common structure" ([`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf), p. 76).

## What the tools cost

The full list is in the HW4 [comparison](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md). The costs that matter most for a new team member:

- **Framework defaults can conflict with your contract, and some of them fail without an error.** Laravel answers a validation failure with 422 (the contract says 400), reads invalid JSON as an empty body, and redirects a rejected token to a login page that does not exist, which caused a 500. Each one needed an override: [`ApiInput.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/app/Support/ApiInput.php) and [`bootstrap/app.php`](https://github.com/ritterpa/csc640/blob/main/code/stage2/src/bootstrap/app.php). The acceptance tests are what exposed them: each one made a test fail.
- **A framework is a dependency that changes.** [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh) and the [Docker image](https://github.com/ritterpa/csc640/blob/main/code/docker/app/Dockerfile) both install the newest Laravel 13 (`^13.0`), so two fresh installs can differ. A built image stays the same until it is rebuilt.
- **A build step.** TypeScript and React need Node and a compile step; the JavaScript version opens straight from the file ([HW3 README](https://github.com/ritterpa/640hw3/blob/main/README.md)). The Stage 2 app runs on dozens of Composer packages that I did not write.
- **More to learn.** The course lesson lists a learning curve and extra boilerplate as costs of both TypeScript and React ([`todo-app.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/2%20High%20level%20languages%20-%20Todo%20app/todo-app.pdf), pp. 22, 34).

## Tradeoffs and limitations

- **The second build had an unfair advantage.** Stage 2 was written after Stage 1, against a contract and tests that already existed. Some of what felt easier was the framework, and some was simply doing it a second time. I cannot separate the two, and I did not track hours per stage.
- **"No raw SQL" is checked by reading the code, not by a test.** The acceptance tests check the behavior, not how it was built.
- **No performance comparison.** Eloquent may run more queries than Stage 1's stored procedures. Nothing measured it (see [Quality attributes](../attributes/)).
- **The framework did not touch the hard parts.** The JWT guard, the error format, the "start a run" rule, and the response shapes were written by hand in both stages. Those are the parts that define this API.

## My take

In HW3 I wrote that type safety catches errors "before the application runs" ([HW3 rubric, answer 1-4](https://github.com/ritterpa/640hw3/blob/main/HW3_rubric.md)). That is true, but HW4 taught me the condition behind it: a tool only helps with the problems it was built for, and its defaults are someone else's decisions. Laravel was built for apps that look like Laravel apps, and every place where my contract was different cost me an override. Before you adopt a framework, write down what your software must do, then check each of the framework's defaults against it. Keep the tests that would catch a default you missed.
