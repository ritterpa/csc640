# Stage 1 vs. Stage 2: What the Tools Changed

Both stages serve the same 13 endpoints and pass the same 74 acceptance tests unchanged: [`Stage 1`](../code/results/stage1-docker-2026-11-28.txt) and [`Stage 2`](../code/results/stage2-docker-2026-11-28.txt) in Docker, and [`Stage 2 through run.sh`](../code/results/stage2-2026-11-28.txt). All runs are recorded in [`acceptance.md`](../plan/acceptance.md#6-results).

**What the higher-level tools automated.** Laravel replaced the plumbing I wrote by hand in Stage 1: the router, request parsing, validation, and the database layer (PDO calls and stored procedures became Eloquent models with no raw SQL). Middleware and the service container made authentication, scopes, and dependencies declarative instead of hand-wired. Docker Compose turned a multi-step, `sudo`-heavy setup (installing packages, then running [`setup-database.sh`](../code/database/setup-database.sh) and [`setup-nginx.sh`](../code/nginx/setup-nginx.sh)) into one command, [`code/docker/setup.sh`](../code/docker/setup.sh). That one command runs both stages against a fresh in-memory database. Testing changed the most: [`code/docker/test.sh`](../code/docker/test.sh) runs every test against both stages without `sudo`. That made it practical to verify each refactor as its own commit.

**What stayed manual.** The parts that define this API still had to be written by hand:
- the JWT guard, which keeps Stage 1's tokens because Sanctum's would fail two tests;
- the error format;
- the "start a run" rule, ported from a stored procedure;
- the Resources that shape each response.

Saving results, recording them in [`acceptance.md`](../plan/acceptance.md), switching between Docker and local services, and the one-time `sudo` step in [`run.sh`](../code/stage2/run.sh) are also still manual.

**Benefits.** There is less custom infrastructure to trust, the structure is conventional, and the setup can be reproduced on any machine with Docker. Stage 2's own code is 1,831 lines against Stage 1's 1,498. The framework did not make it smaller, because the SOLID refactors split it into more small classes (Resources, enums, an action class).

**Costs.** Many Laravel defaults conflicted with the contract and had to be overridden:
- validation returns 422, not 400;
- invalid JSON was silently read as an empty body;
- a rejected token redirected to a login page, which caused a 500;
- `php artisan serve` strips environment variables, so settings must be written to `.env`.

Two other costs: [`run.sh`](../code/stage2/run.sh) downloads the latest Laravel 13 on each fresh install, so versions can drift, and Stage 2's error *messages* use Laravel's wording. The status codes and error codes, which the tests check, are identical. The response comparisons run for each Stage 2 refactor also exposed a bug both stages shared: `{}` came back as `[]`. It was fixed in both stages and added as test E08-S2.
