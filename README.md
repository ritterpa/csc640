# InfraLogging REST API

CSC 640 High Quality Software Product, Option 2 (REST API)

IT Operations runs dozens of administrative PowerShell scripts that write structured logging events (runs, log entries, exceptions, and performance metrics) to a MySQL database. Today the only way to read those logs is to query SQL directly.

This project builds a REST API that serves the log data as JSON, protected by bearer tokens, plus HTML/JavaScript pages that call the API to browse runs, logs, and reports.

The project is built in two stages that pass the same acceptance tests:

| Stage | Technology | Status |
|---|---|---|
| Stage 1 | Raw PHP + MySQL, served through NGINX | Complete: [`stage1`](https://github.com/ritterpa/csc640/tree/stage1) |
| Stage 2 | Laravel, automation scripts, Docker, Hugo, GitHub Actions | Complete: [`stage2`](https://github.com/ritterpa/csc640/tree/stage2) |

**Submitted versions:** tag [`stage1`](https://github.com/ritterpa/csc640/tree/stage1) (Stage 1) and tag [`stage2`](https://github.com/ritterpa/csc640/tree/stage2) (Stage 2). To review exactly one of them, run `git checkout stage1` or `git checkout stage2` after cloning.

**Recommended way to run it:** Docker. See [`Setup (Docker, recommended)`](#setup-docker-recommended): one command starts MySQL, Stage 1, and Stage 2, and one more runs all the tests. The setups without Docker are kept as alternatives: [`Stage 2 with run.sh`](#setup-stage-2-laravel-with-runsh) and [`Stage 1 with NGINX`](#setup-stage-1).

## Project Documents

- [`Acceptance tests`](plan/acceptance.md): 74 executable tests for all 13 APIs, the seed data, and the test results.
- [`Stage 1 plan`](plan/HW4_plan_stage1.md) and [`Stage 2 plan`](plan/HW4_plan_stage2.md): milestones with planned and actual dates.
- [`Stage 1 vs. Stage 2 comparison`](presentation/comparison.md): what Laravel and Docker automated, what stayed manual, and the benefits and costs, with links to both stages' test results.
- [`Stage 1 evaluation`](plan/stage1_evaluation.md) and [`Stage 2 evaluation`](plan/stage2_evaluation.md) (includes the SOLID review of the Laravel code).
- [`Stage 1 tutorial`](presentation/stage1-tutorial.md) ([`PDF`](presentation/stage1-tutorial.pdf)): Marp slides explaining every endpoint's method, path, inputs, outputs, and authentication, with real success and failure examples.
- [`Saved test results`](code/results/): output of each acceptance test run, including the milestone re-runs.
- [`Database schema`](code/database/Deploy-InfraLogging.mysql.sql): tables, indexes, stored procedures, and the API login table.
- [`Documentation site`](https://ritterpa.github.io/csc640/): the Stage 2 tutorial (Hugo, Hextra theme), built from [`presentation/site/`](presentation/site/) and published to GitHub Pages by [`.github/workflows/hugo.yml`](.github/workflows/hugo.yml) on every push.
- **HW5, Quality Software:** the [`report`](https://ritterpa.github.io/csc640/quality/) (a section of the documentation site, source in [`presentation/site/content/quality/`](presentation/site/content/quality/)), the [`presentation`](presentation/quality-software.md) ([`PDF`](presentation/quality-software.pdf)), the [`plan`](plan/HW5_plan.md) with planned and actual dates, and the [`rubric`](plan/HW5_rubric.md).
- [`Canvas progress page`](https://nku.instructure.com/courses/92884/pages/individual-project-progress-page-of-paul-ritter-in-csc640) (requires NKU Canvas login).

## APIs

All endpoints except login require `Authorization: Bearer <token>`. Read endpoints need `read` scope; write endpoints need `read write` scope. The full request and response contract is in [`acceptance.md`](plan/acceptance.md).

| # | Method | Endpoint | Scope | Purpose |
|---:|---|---|---|---|
| 1 | GET | `/api/v1/scripts` | read | Script catalog |
| 2 | GET | `/api/v1/scripts/{scriptId}` | read | One script, with run counts |
| 3 | GET | `/api/v1/runs` | read | Run history (filters, pagination) |
| 4 | GET | `/api/v1/runs/{runId}` | read | One run |
| 5 | POST | `/api/v1/runs` | write | Start a run |
| 6 | PATCH | `/api/v1/runs/{runId}` | write | Finish or update a run |
| 7 | GET | `/api/v1/runs/{runId}/logs` | read | Log entries for a run |
| 8 | POST | `/api/v1/runs/{runId}/logs` | write | Add a log entry |
| 9 | GET | `/api/v1/runs/{runId}/exceptions` | read | Exceptions for a run |
| 10 | GET | `/api/v1/runs/{runId}/metrics` | read | Metrics for a run |
| 11 | GET | `/api/v1/reports/execution-summary` | read | Totals, success rate, average duration |
| 12 | GET | `/api/v1/reports/failing-scripts` | read | Scripts ranked by failures |
| 13 | POST | `/api/v1/auth/login` | public | Exchange username and password for a JWT |

**Data operations:** Create (`POST /runs`, `POST /runs/{runId}/logs`), Read (the 9 `GET` endpoints), and Update (`PATCH /runs/{runId}`). There is no Delete endpoint by design: run logs are an append-only audit trail and deleting them is **not a valid business use case**, so no API call can remove them. 

## Repository Layout

```text
code/
  database/       Deploy-InfraLogging.mysql.sql (schema), setup-database.sh config script
  nginx/          setup-nginx.sh config script
  stage1/         Raw PHP API (Stage 1)
  stage2/         Laravel API (Stage 2)
    run.sh        builds, configures, and starts it on port 8181
    src/          the project's own Laravel files, copied over a fresh Laravel project
  docker/         setup.sh, test.sh, the Stage 1 and Stage 2 images, MySQL account setup
  tests/          acceptance.sh, seed.sql
  results/        Saved test-run output
plan/             acceptance.md, stage plans, stage evaluations
presentation/     Stage 1 tutorial (Marp source and PDF); Hugo site source (Stage 2)
docker-compose.yml  MySQL, Stage 1, and Stage 2 as one Docker Compose stack
CLAUDE.md         instructions for the Claude Code agent (see AI Assistance)
.github/workflows/  hugo.yml: builds and publishes the documentation site
```

## Setup (Docker, recommended)

**This is the recommended way to run the project.** One command builds and starts everything, and one more runs every test against both stages. Nothing but Docker and the test tools is installed on your machine.

Docker Compose runs MySQL, Stage 1, and Stage 2 together ([`docker-compose.yml`](docker-compose.yml)). Stage 1 is served by PHP's built-in server instead of NGINX, and both stages use one database. The database is kept in memory, so it starts empty each time and the tests load their own data.

**Prerequisites:** Ubuntu in WSL (no PHP, MySQL server, or NGINX needed), with ports 3306, 8180, and 8181 free. If you have also used the setups without Docker (below) and their services are running, stop them first: `sudo systemctl stop mysql nginx php8.5-fpm`, and stop [`run.sh`](code/stage2/run.sh).

**Steps:**

1. Install Docker and the tools the test runner uses, and let your user run Docker without `sudo`:
   ```bash
   sudo apt update
   sudo apt install docker.io docker-compose-v2 curl jq openssl mysql-client git -y
   sudo usermod -aG docker $USER
   ```
   Close the terminal and run `wsl --shutdown` in Windows, then reopen it so the group change applies.

2. Clone the repo (or use your existing clone, on `main`):
   ```bash
   mkdir -p ~/projects && cd ~/projects
   git clone https://github.com/ritterpa/csc640
   cd csc640
   ```

3. Build and start everything. This creates `.env` at the repository root with random passwords and secrets (git-ignored), builds the images, and waits until all three services are healthy. It is safe to rerun.
   ```bash
   ./code/docker/setup.sh
   ```

4. Run the acceptance tests against both stages:
   ```bash
   ./code/docker/test.sh
   ```
   Verify that each stage shows 74 passed and 0 failed. Add `--stage 1` or `--stage 2` to test one stage, and `--save` to save the results in [`code/results/`](code/results/).

5. Open the [web pages](#web-pages) on Stage 1 at [`http://localhost:8180/`](http://localhost:8180/) or on Stage 2 at [`http://localhost:8181/`](http://localhost:8181/). Stage 1's API is at [`http://localhost:8180/api/v1`](http://localhost:8180/api/v1), and Stage 2's at [`http://localhost:8181/api/v1`](http://localhost:8181/api/v1).

6. Stop the stack when done:
   ```bash
   docker compose down
   ```

## Setup (Stage 2: Laravel with run.sh)

*The alternative to Docker for Stage 2.* It installs PHP, Composer, and MySQL on Ubuntu and runs Laravel directly, the way the ASE 230 Laravel module does. Use it if you can't use Docker, or to see each step that the Docker image automates.

[`code/stage2/run.sh`](code/stage2/run.sh) creates a fresh Laravel project in `code/stage2/api/` (not committed), adds the JWT library, creates a least-privilege MySQL account, writes `.env`, copies the project's own files from [`code/stage2/src/`](code/stage2/src/) over it, and starts `php artisan serve` on port 8181. It is adapted from the ASE 230 script [`run1-5.sh`](https://github.com/nkuase/ase230/blob/main/module2/code/1_Laravel/5.%20Bearer%20Token%20APIs/run1-5.sh); its header explains what changed and why.

**Prerequisites:** Ubuntu in WSL with MySQL and the database from [`Setup (Stage 1)`](#setup-stage-1) (steps 1–4, below), plus PHP 8.3 or later with the extensions Laravel needs, and Composer. Tested on Ubuntu 26.04, whose packages give PHP 8.5.

**Steps:**

1. Install PHP's extra extensions and Composer:
   ```bash
   sudo apt install composer unzip php-curl php-intl php-mbstring php-xml php-zip -y
   ```

2. Use the latest code (the Stage 1 steps check out the `stage1` tag):
   ```bash
   cd ~/projects/csc640
   git checkout main
   git pull
   ```

3. Make sure MySQL is running and the schema and test logins are current (safe to rerun):
   ```bash
   sudo service mysql start
   sudo ./code/database/setup-database.sh --test-logins
   ```

4. Build, configure, and start Stage 2. The first run downloads Laravel and asks for `sudo` once, to create the MySQL account. The server stays in the foreground; stop it with Ctrl+C.
   ```bash
   ./code/stage2/run.sh
   ```

5. In a second terminal, run the acceptance tests:
   ```bash
   cd ~/projects/csc640
   ./code/tests/acceptance.sh --stage 2
   ```
   Verify that all 74 tests passed and that 0 failed.

The API is at [`http://localhost:8181/api/v1`](http://localhost:8181/api/v1), and the [web pages](#web-pages) at [`http://localhost:8181/`](http://localhost:8181/). Stage 1 can keep running on port 8180 at the same time.

## Setup (Stage 1)

*The original Stage 1 setup without Docker*, with NGINX and PHP-FPM, as submitted for HW4 Part 2. [`Docker`](#setup-docker-recommended) (above) also runs Stage 1, using PHP's built-in server instead of NGINX.

**Prerequisites:**
- The setup instructions assume you have a fresh install of Ubuntu running in WSL. No other prerequisites are assumed.

**Steps:**

1. Install the basic packages needed for the project: Mysql, nginx, php-fpm, php-mysql, curl, jq, openssl, and git.

   ```bash
   sudo apt update
   sudo apt install mysql-server nginx php-fpm php-mysql curl jq openssl git -y
   sudo service mysql start
   ```

2. Make projects directory in user's home directory:

   ```bash
   cd ~
   mkdir projects
   cd projects
   ```

3. Clone the repo with git:
   ```bash
   git clone https://github.com/ritterpa/csc640
   cd csc640
   git checkout stage1
   ```

4. Setup the database:
   ```bash
   sudo ./code/database/setup-database.sh --test-logins
   ```

5. Setup nginx:
   ```bash
   sudo ./code/nginx/setup-nginx.sh
   ```

6. Run acceptance tests
   ```bash
   ./code/tests/acceptance.sh
   ```
    Verify that all 73 tests passed and that 0 failed.

 7. Open the site in a browser at [`http://localhost:8180/`](http://localhost:8180/)

## Web Pages

Open either stage's address in a browser ([`http://localhost:8180/`](http://localhost:8180/) for Stage 1, [`http://localhost:8181/`](http://localhost:8181/) for Stage 2) and sign in with an API account. The pages call the same REST API as the tests, on the server that served them:

- **Runs:** run history with filters by script, status, and date, plus paging.
- **Run details:** run information, then the run's logs (as a console transcript, filterable by level), exceptions, and metrics.
- **Scripts:** the script catalog, and each script's run counts and latest run.
- **Reports:** the execution summary and the scripts with the most failures, filterable by date and team.
- **Start a run, finish a run, and add a log entry:** shown only to accounts with write scope.

The pages are plain HTML, CSS, and JavaScript in [`code/stage1/public`](code/stage1/public) ([`index.html`](code/stage1/public/index.html) and [`assets/`](code/stage1/public/assets)), with no build step. Stage 2 serves the same files: [`run.sh`](code/stage2/run.sh) and the Docker [`entrypoint.sh`](code/docker/app/entrypoint.sh) copy them into Laravel's `public/`, and [`routes/web.php`](code/stage2/src/routes/web.php) serves `index.html` at `/`. Because the pages call the API at the relative path `/api/v1`, they use whichever stage served them. The sign-in token is kept in the browser tab's session storage and cleared when the tab closes.

## Running the Acceptance Tests

The same 74 tests run against both stages. The runner resets the database to known seed data, logs in as the seeded test users, and exits nonzero if any test fails.

```bash
./code/docker/test.sh --save                                                      # recommended: both stages in Docker, plus the Stage 2 unit tests
./code/tests/acceptance.sh --stage 2 | tee code/results/stage2-$(date +%F).txt    # without Docker: Stage 2 (Laravel, started by run.sh)
./code/tests/acceptance.sh | tee code/results/stage1-$(date +%F).txt              # without Docker: Stage 1 (default stage, NGINX)
```

Each stage's settings (API address, `.env` file, database command) are at the top of [`code/tests/acceptance.sh`](code/tests/acceptance.sh); [`code/docker/test.sh`](code/docker/test.sh) runs the same script against the containers. The output starts by naming the stage and code version tested.

The results of each run are recorded in the Results section of [`acceptance.md`](plan/acceptance.md).

### Unit Tests (Stage 2)

The Stage 2 helpers also have PHPUnit unit tests, in [`code/stage2/src/tests/Unit/`](code/stage2/src/tests/Unit/). They check the rules the acceptance tests reach only through HTTP: date parsing and the date-only `to` rule, JSON objects kept as objects, the JWT checks, the error format, input validation, and the scope check. They need no database and run in under a second. [`code/docker/test.sh`](code/docker/test.sh) runs them before the acceptance tests whenever Stage 2 is tested; `--save` writes their output to `code/results/stage2-unit-<date>.txt`. To run only the unit tests:

```bash
docker compose exec -T app php artisan test --testsuite=Unit       # in Docker
cd code/stage2/api && php artisan test --testsuite=Unit            # without Docker, after run.sh
```

Code that needs the database (starting and finishing runs, the reports, the controllers) is covered by the acceptance tests instead.

## Documentation Site

The tutorial site's source is in [`presentation/site/`](presentation/site/), a Hugo site that uses the [`Hextra`](https://github.com/imfing/hextra) theme. The theme is a git submodule pinned to release v0.13.0. GitHub Actions builds and publishes the site on every push to `main`. To preview it locally (Hugo 0.146 or later):

```bash
git submodule update --init                 # downloads the theme (or clone with --recurse-submodules)
sudo apt install hugo -y
cd presentation/site
hugo server                                 # http://localhost:1313/csc640/
```

## References

- ASE 230 [`module 1`](https://github.com/nkuase/ase230/tree/main/module1) (PHP and MySQL): Stage 1.
- ASE 230 [`module 2`](https://github.com/nkuase/ase230/tree/main/module2) (Laravel): Stage 2.
- ASE 230 [`module 3`](https://github.com/nkuase/ase230/tree/main/module3) (Docker, Hugo, GitHub): automation and documentation.

Stage 1 is based on ASE 230 Module 1 ([`module1/pdf/`](https://github.com/nkuase/ase230/tree/main/module1/pdf) in [`nkuase/ase230`](https://github.com/nkuase/ase230)):

| Part of Stage 1 | Slides (file, pages) |
|---|---|
| Database access with PDO and prepared statements ([`App.php`](code/stage1/src/App.php), controllers) | [`2_Connect_PHP_with_MySQL/3. CRUD operation using PDO.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/2_Connect_PHP_with_MySQL/3.%20CRUD%20operation%20using%20PDO.pdf), pp. 5, 7–20; [`6_RestAPI/3. Connecting REST API Server to MySQL with PDO.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/6_RestAPI/3.%20Connecting%20REST%20API%20Server%20to%20MySQL%20with%20PDO.pdf), pp. 11, 15–23 |
| Reading JSON request bodies and setting status codes ([`Request.php`](code/stage1/src/Request.php), [`Response.php`](code/stage1/src/Response.php)) | [`3_Request_and_Response_with_PHP/3. POST and PUT JSON Requests.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/3_Request_and_Response_with_PHP/3.%20POST%20and%20PUT%20JSON%20Requests.pdf), pp. 14–21 |
| Routing and REST structure ([`Router.php`](code/stage1/src/Router.php), [`public/index.php`](code/stage1/public/index.php)) | [`6_RestAPI/2. Building REST API Server with PHP and JSON.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/6_RestAPI/2.%20Building%20REST%20API%20Server%20with%20PHP%20and%20JSON.pdf), pp. 9–13, 18–46 |
| Bearer token authentication and password checking ([`Auth.php`](code/stage1/src/Auth.php), [`AuthController.php`](code/stage1/src/Controllers/AuthController.php)) | [`7_Security/Basics/3. Bearer Token Authentication.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/7_Security/Basics/3.%20Bearer%20Token%20Authentication.pdf), pp. 4–19 |
| JWT signing and verification ([`Jwt.php`](code/stage1/src/Jwt.php)) | [`7_Security/Advanced/3. JWT Token.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/7_Security/Advanced/3.%20JWT%20Token.pdf), pp. 13–14, 24–26 |
| Input validation ([`Validator.php`](code/stage1/src/Validator.php)) | [`7_Security/Advanced/2. Input Validation with Validator.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/7_Security/Advanced/2.%20Input%20Validation%20with%20Validator.pdf), pp. 25–26, 46–51 |
| NGINX with PHP-FPM ([`setup-nginx.sh`](code/nginx/setup-nginx.sh)) | [`5_Webserver_using_NGINX/2. Setting up NGINX for PHP.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/5_Webserver_using_NGINX/2.%20Setting%20up%20NGINX%20for%20PHP.pdf), pp. 12, 16, 24–26 |
| Testing the API with curl ([`acceptance.sh`](code/tests/acceptance.sh)) | [`6_RestAPI/4. Testing REST API Server.pdf`](https://github.com/nkuase/ase230/blob/main/module1/pdf/6_RestAPI/4.%20Testing%20REST%20API%20Server.pdf), pp. 6–13 |

Stage 2 is based on ASE 230 Modules 2 and 3 ([`module2/pdf/`](https://github.com/nkuase/ase230/tree/main/module2/pdf) and [`module3/pdf/`](https://github.com/nkuase/ase230/tree/main/module3/pdf) in [`nkuase/ase230`](https://github.com/nkuase/ase230)). Page numbers are PDF pages, as a PDF viewer shows them.

| Part of Stage 2 | Slides (file, pages) |
|---|---|
| Laravel project and [`run.sh`](code/stage2/run.sh) prerequisites (PHP, Composer, `composer create-project`, `php artisan serve`) | [`0_story_telling/laravel_install.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/0_story_telling/laravel_install.pdf), pp. 1–2, 23–24, 27; [`1_Laravel/2. Laravel Installation and Project Structure.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/1_Laravel/2.%20Laravel%20Installation%20and%20Project%20Structure.pdf), pp. 5–7, 10–13 |
| [`run.sh`](code/stage2/run.sh), adapted from [`run1-5.sh`](https://github.com/nkuase/ase230/blob/main/module2/code/1_Laravel/5.%20Bearer%20Token%20APIs/run1-5.sh) (its header lists the changes) | [`1_Laravel/5-2. run1-5.sh.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/1_Laravel/5-2.%20run1-5.sh.pdf), pp. 3–12 |
| Routes and controllers ([`routes/api.php`](code/stage2/src/routes/api.php), the `/api/v1` route group, [`Http/Controllers/`](code/stage2/src/app/Http/Controllers)) | [`1_Laravel/3. Routes and Controllers.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/1_Laravel/3.%20Routes%20and%20Controllers.pdf), pp. 3–4, 6–11; [`1_Laravel/6-5. (Optional) Advanced MVC in Laravel.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/1_Laravel/6-5.%20%28Optional%29%20Advanced%20MVC%20in%20Laravel.pdf), pp. 3–5 |
| Eloquent models over the existing tables, relationships, and run counts ([`app/Models/`](code/stage2/src/app/Models)) | [`1_Laravel/4-1. Models and Database.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/1_Laravel/4-1.%20Models%20and%20Database.pdf), pp. 7–8, 16, 22–23; [`2_ORM/2. Eloquent Basics.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/2_ORM/2.%20Eloquent%20Basics.pdf), pp. 4–10; [`2_ORM/3-2. (Optional) Eloquent Relationships and Queries.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/2_ORM/3-2.%20%28Optional%29%20Eloquent%20Relationships%20and%20Queries.pdf), pp. 3–5, 11–13 |
| Bearer token authentication and the scope middleware (`auth:jwt`, `RequireScope`); JWT kept instead of Sanctum tokens | [`1_Laravel/5-1. Bearer Token APIs.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/1_Laravel/5-1.%20Bearer%20Token%20APIs.pdf), pp. 5–8, 10 (Sanctum token vs. JWT), 19–21; `6-5. (Optional) Advanced MVC in Laravel.pdf`, p. 4 |
| Validation errors kept at Stage 1's 400 instead of Laravel's 422 (`ApiInput`); 404 for missing records | `6-5. (Optional) Advanced MVC in Laravel.pdf`, pp. 6–7; `4-1. Models and Database.pdf`, pp. 29–30; `2. Eloquent Basics.pdf`, p. 10 |
| Dockerfiles for Stage 1 and Stage 2 ([`code/docker/stage1/`](code/docker/stage1/), [`code/docker/app/`](code/docker/app/)) | [`1_Docker/2. Docker and PHP.pdf`](https://github.com/nkuase/ase230/blob/main/module3/pdf/1_Docker/2.%20Docker%20and%20PHP.pdf), pp. 8–10; [`1_Docker/4-1. Containerizing Laravel with Docker.pdf`](https://github.com/nkuase/ase230/blob/main/module3/pdf/1_Docker/4-1.%20Containerizing%20Laravel%20with%20Docker.pdf), pp. 27–35 |
| Docker Compose: MySQL service, health checks, settings in `.env`, volumes ([`docker-compose.yml`](docker-compose.yml), [`setup.sh`](code/docker/setup.sh)) | [`1_Docker/3. Docker with PHP and NGINX.pdf`](https://github.com/nkuase/ase230/blob/main/module3/pdf/1_Docker/3.%20Docker%20with%20PHP%20and%20NGINX.pdf), pp. 4–9, 19–20, 24–25; `4-1. Containerizing Laravel with Docker.pdf`, pp. 9–15, 36–43; [`1_Docker/4-2. run1-5-docker.sh.pdf`](https://github.com/nkuase/ase230/blob/main/module3/pdf/1_Docker/4-2.%20run1-5-docker.sh.pdf), pp. 16–17 |
| Testing with curl, including missing, invalid, and valid tokens (`acceptance.sh --stage 2`, [`code/docker/test.sh`](code/docker/test.sh)) | [`1_Laravel/5-3. Testing Bearer Tokens.pdf`](https://github.com/nkuase/ase230/blob/main/module2/pdf/1_Laravel/5-3.%20Testing%20Bearer%20Tokens.pdf), pp. 2, 7–8; [`1_Docker/4-3. Testing Laravel in Docker.pdf`](https://github.com/nkuase/ase230/blob/main/module3/pdf/1_Docker/4-3.%20Testing%20Laravel%20in%20Docker.pdf), pp. 3–12 |
| Hugo site ([`presentation/site/`](presentation/site/): [`hugo.toml`](presentation/site/hugo.toml), `baseURL`, content pages) | [`0_story_telling/hugo_installation.pdf`](https://github.com/nkuase/ase230/blob/main/module3/pdf/0_story_telling/hugo_installation.pdf), pp. 1–7; [`2_Hugo/2. Getting Started with Hugo.pdf`](https://github.com/nkuase/ase230/blob/main/module3/pdf/2_Hugo/2.%20Getting%20Started%20with%20Hugo.pdf), pp. 4–13 |
| GitHub Actions publishing to GitHub Pages ([`.github/workflows/hugo.yml`](.github/workflows/hugo.yml)) | [`3_Github_io/4. Github_io_Hugo_Deployment.pdf`](https://github.com/nkuase/ase230/blob/main/module3/pdf/3_Github_io/4.%20Github_io_Hugo_Deployment.pdf), pp. 3, 5–6, 11, 13 |

The slides don't cover two parts of Stage 2, which follow the Laravel documentation instead: the API Resources that build every response ([`Eloquent: API Resources`](https://laravel.com/docs/eloquent-resources)), and the custom stateless `jwt` guard ([`closure request guards`](https://laravel.com/docs/authentication#closure-request-guards)).

## AI Assistance

### Stage 1

I used Claude (Anthropic) for the following:

- Converting the original SQL Server deployment script to MySQL.
- Adding the `ApiUser` login table to the schema.
- Drafting the acceptance tests, the seed data, and the [`acceptance.sh`](code/tests/acceptance.sh) test runner.
- Generating the Stage 1 PHP code in [`code/stage1`](code/stage1) (router, JWT authentication, validation, and controllers).
- Generating the web pages in [`code/stage1/public`](code/stage1/public) ([`index.html`](code/stage1/public/index.html), [`assets/app.js`](code/stage1/public/assets/app.js), [`assets/styles.css`](code/stage1/public/assets/styles.css)).
- Writing the setup scripts [`code/database/setup-database.sh`](code/database/setup-database.sh) and [`code/nginx/setup-nginx.sh`](code/nginx/setup-nginx.sh).
- Making the test runner work as one command (reading the JWT secret from `.env`, falling back to `sudo mysql`, and checking the setup before testing).
- Adding the `--stage` option to the test runner, so the testing config variables can be changed to work with both stages.
- Generating the Stage 1 tutorial in [`presentation/`](presentation/), with examples captured from the running API.
- Drafting [`stage1_evaluation.md`](plan/stage1_evaluation.md).
- Reviewing homework submissions against the course requirements.

### Stage 2: an agentic engineering approach

For Stage 2 I used an agentic engineering approach with Claude Code. Instead of pasting code in and out of a chat, Claude Code works as an agent inside the repository: it reads the code, makes changes, runs the acceptance tests itself, and reports the results. My role is to set the direction, review each change, and decide what gets committed. In practice this means:

- **Written instructions for the agent.** [`CLAUDE.md`](CLAUDE.md) describes the project, the Windows/WSL environment, the commands, the Stage 2 architecture, and the rules the agent must follow (for example, never commit from the WSL side, and confirm with me before deleting anything).
- **The agent tests its own work.** The Docker Compose stack lets the agent run all 74 acceptance tests against both stages with one allowlisted command ([`code/docker/test.sh`](code/docker/test.sh)), without `sudo`. For refactors, it also compared the API's exact responses before and after each change to confirm that nothing changed.
- **I stay in control of commits.** [`.claude/settings.json`](.claude/settings.json) makes `git commit` and `git push` ask for my approval every time. The agent shows me the diff and the test results, and I approve or redirect it.
- **One small, verified step at a time.** Each change is planned first, then made as its own commit, followed by a separate commit with the saved test results in [`code/results/`](code/results/) and a row in the Results table in [`plan/acceptance.md`](plan/acceptance.md).

Claude Code did the following in Stage 2:

- Generating the Stage 2 Laravel code in [`code/stage2`](code/stage2) for Milestones 1–3:
  - the Eloquent models over the existing schema;
  - the custom `jwt` guard (`JwtTokens`) and the `RequireScope` middleware;
  - the controllers and Resources for all 13 endpoints, including the two reports;
  - the error handling (`ApiException`, `ApiError`), and the input and date helpers (`ApiInput`, `DateInput`, `Format`);
  - the build and setup script [`code/stage2/run.sh`](code/stage2/run.sh).
- Writing [`CLAUDE.md`](CLAUDE.md) and the project's [`.claude/settings.json`](.claude/settings.json) (the test allowlist and the commit/push approvals).
- Building the Docker Compose stack: [`docker-compose.yml`](docker-compose.yml), the Stage 1 and Stage 2 images, the database setup ([`code/docker/db-init/`](code/docker/db-init/)), [`code/docker/setup.sh`](code/docker/setup.sh) and [`code/docker/test.sh`](code/docker/test.sh), and [`.gitattributes`](.gitattributes).
- Analyzing Stage 2 against the SOLID principles and refactoring the violations I chose to fix:
  - the `StartRun` action, which moves the "start a run" rule out of `RunController`;
  - `Run::finish()` for the run duration;
  - Resources for the responses that controllers had built by hand;
  - the `RunStatus` and `LogLevel` enums;
  - `Format::jsonText()` for JSON encoding;
  - the per-status run counts built from `RunStatus` (`withRunCounts`);
  - the `FiltersByDateRange` query scope for the from/to filters;
  - removing the `ApiError`/`ApiException` dependency cycle;
  - reading the clock through `CarbonImmutable::now()`;
  - injecting `JwtTokens` and the password hasher into `AuthController`.
- A second SOLID review, and the two fixes I chose from it: `ExecutionSummary` (the report's calculations, moved out of `ReportController`) and the `DateRange` value object.
- Finding and fixing a bug in both stages, where an empty JSON object `{}` was stored and returned as `[]`, and adding acceptance test E08-S2 for it (73 → 74 tests).
- Moving both Docker images to PHP 8.5, matching the setup without Docker.
- Checking the repository against the HW4 Part 3 requirements and listing what was still missing.
- Updating the plan and contract documents: the actual dates and plan changes for Milestones 2 and 3 in [`plan/HW4_plan_stage2.md`](plan/HW4_plan_stage2.md), and the run instructions and the appendix copy of [`acceptance.sh`](code/tests/acceptance.sh) in [`plan/acceptance.md`](plan/acceptance.md).
- Writing the README's Stage 2 sections:
  - the setup instructions for [`run.sh`](code/stage2/run.sh) and for Docker;
  - the repository layout;
  - the ASE 230 module 2 and 3 references (Claude Code read the slides to find the file and page for each part).
- Building the Hugo tutorial site in [`presentation/site/`](presentation/site/):
  - setting up the Hextra theme;
  - writing the pages, adapted from the Stage 1 tutorial;
  - scripts that re-ran every example request against Stage 2 and generated the 13 endpoint pages from the responses;
  - updating the GitHub Actions workflow that publishes the site.
- Drafting [`presentation/comparison.md`](presentation/comparison.md).
- Drafting [`plan/stage2_evaluation.md`](plan/stage2_evaluation.md): the SOLID review, and the graded sections with their evidence.
- Fixing the slides that overflowed in Marp, after I checked every deck by hand: the Milestone 1 comment in the Stage 2 plan, and the evaluation's "Left As Is" SOLID table, now split across two slides.
- Closing out Milestone 4: the actual dates in [`plan/HW4_plan_stage2.md`](plan/HW4_plan_stage2.md) and the schedule evidence in [`plan/stage2_evaluation.md`](plan/stage2_evaluation.md), and marking Stage 2 complete in this README.
- Linking the documentation: every file name, folder, commit hash, tag, and URL in the Markdown files is now a link (including the ASE 230 material), with the link text in code style for a consistent look.
- Drafting updates to my Canvas project and progress pages.
- Planning and writing the Stage 2 unit tests in [`code/stage2/src/tests/Unit/`](code/stage2/src/tests/Unit/) (69 tests), and running them from [`code/docker/test.sh`](code/docker/test.sh). Claude Code also checked that a failing unit test makes [`test.sh`](code/docker/test.sh) fail.
- Making Docker the clearly recommended way to run the project, in this README and the tutorial site ([`9b2602b`](https://github.com/ritterpa/csc640/commit/9b2602b)).
- Finding why [`setup.sh`](code/docker/setup.sh) gave "permission denied" in a fresh Ubuntu clone (it and [`test.sh`](code/docker/test.sh) were committed without the executable bit, which WSL's `/mnt/c` hides) and fixing it ([`a795145`](https://github.com/ritterpa/csc640/commit/a795145)).
- Serving the [web pages](#web-pages) from Stage 2 as well: [`routes/web.php`](code/stage2/src/routes/web.php) serves `index.html` at `/`, and [`run.sh`](code/stage2/run.sh) and the Docker [`entrypoint.sh`](code/docker/app/entrypoint.sh) copy the pages from [`code/stage1/public`](code/stage1/public) at startup ([`4ace33a`](https://github.com/ritterpa/csc640/commit/4ace33a)).

### HW5: Quality Software documentation

Claude Code worked the same way for HW5:

- Planning the deliverables and milestones in [`plan/HW5_plan.md`](plan/HW5_plan.md).
- Reading the CSC 640 course PDFs and finding the page for each idea the report cites.
- Drafting the report pages in [`presentation/site/content/quality/`](presentation/site/content/quality/), and the Marp [`presentation`](presentation/quality-software.md).
- Checking every number, commit, and date against this repository, the HW3 repository, and the saved test results, and checking that every link works.
- Filling in the Author's Links in [`plan/HW5_rubric.md`](plan/HW5_rubric.md).

I chose the structure and reviewed every page and slide. The report's [Sources and AI assistance](https://ritterpa.github.io/csc640/quality/sources/) page has the details.

I reviewed all AI-generated material and am responsible for it, and I can explain how the code and tests work.
