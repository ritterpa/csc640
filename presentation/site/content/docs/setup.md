---
title: Setup
weight: 2
---

**Docker is the recommended way to run Stage 2.** One command starts MySQL, Stage 1, and Stage 2, and one more runs every test against both stages. The alternative, starting Laravel directly with [`run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh), installs PHP, Composer, and MySQL on your machine instead. Both use Ubuntu in WSL and pass the same 74 tests. They use the same ports (3306, 8180, 8181), so run only one at a time.

## Option A: Docker (recommended)

Docker Compose runs MySQL, Stage 1, and Stage 2 together from [`docker-compose.yml`](https://github.com/ritterpa/csc640/blob/main/docker-compose.yml). No PHP, MySQL server, or NGINX is needed on your machine. The database lives in memory, so it starts empty each time, and the tests load their own data.

{{% steps %}}

### Install Docker and the test tools

```bash
sudo apt update
sudo apt install docker.io docker-compose-v2 curl jq openssl mysql-client git -y
sudo usermod -aG docker $USER
```

Close the terminal, run `wsl --shutdown` in Windows, and reopen it so the group change applies.

### Clone the repository

```bash
mkdir -p ~/projects && cd ~/projects
git clone https://github.com/ritterpa/csc640
cd csc640
```

### Build and start everything

```bash
./code/docker/setup.sh
```

This creates `.env` at the repository root with random passwords and secrets (it is git-ignored), builds the images, and waits until all three services are healthy. It is safe to run again.

### Use it

- Stage 1 web pages and API: [`http://localhost:8180/`](http://localhost:8180/)
- Stage 2 web pages: [`http://localhost:8181/`](http://localhost:8181/) (the same pages as Stage 1, copied from [`code/stage1/public`](https://github.com/ritterpa/csc640/tree/main/code/stage1/public) at startup, so they call Stage 2's API)
- Stage 2 API: [`http://localhost:8181/api/v1`](http://localhost:8181/api/v1)
- Run the tests: see [`Testing`](../testing).
- Stop the stack: `docker compose down`

{{% /steps %}}

## Option B: Laravel with `run.sh` (without Docker)

[`code/stage2/run.sh`](https://github.com/ritterpa/csc640/blob/main/code/stage2/run.sh) is adapted from the ASE 230 script [`run1-5.sh`](https://github.com/nkuase/ase230/blob/main/module2/code/1_Laravel/5.%20Bearer%20Token%20APIs/run1-5.sh). It does the following:

1. Checks the prerequisites.
2. Creates a fresh Laravel project in `code/stage2/api/` (not committed) and adds the JWT library.
3. Creates a least-privilege MySQL account (SELECT, INSERT, and UPDATE; no DELETE).
4. Writes `.env`.
5. Copies the project's own files from [`code/stage2/src/`](https://github.com/ritterpa/csc640/tree/main/code/stage2/src) over the new project.
6. Starts `php artisan serve` on port 8181.

It can be run again at any time.

**Prerequisites:** MySQL with the `InfrastructureLogging` schema, PHP 8.3 or later with the extensions Laravel needs, and Composer. Tested on Ubuntu 26.04, which installs PHP 8.5.

{{% steps %}}

### Install the packages

```bash
sudo apt update
sudo apt install mysql-server php-fpm php-mysql curl jq openssl git -y
sudo apt install composer unzip php-curl php-intl php-mbstring php-xml php-zip -y
```

If the Docker stack is running, stop it first (`docker compose down`) so MySQL can use port 3306.

### Clone the repository

```bash
mkdir -p ~/projects && cd ~/projects
git clone https://github.com/ritterpa/csc640
cd csc640
```

### Set up the database

```bash
sudo service mysql start
sudo ./code/database/setup-database.sh --test-logins
```

This deploys the schema and creates the test logins `reader` and `writer`. It is safe to run again.

### Build, configure, and start Stage 2

```bash
./code/stage2/run.sh
```

The first run downloads Laravel and asks for `sudo` once, to create the MySQL account. The server stays in the foreground at [`http://localhost:8181`](http://localhost:8181); stop it with Ctrl+C. Use `./code/stage2/run.sh --setup-only` to build and configure without starting it.

{{% /steps %}}

To run Stage 1 without Docker as well, see [`Setup (Stage 1)`](https://github.com/ritterpa/csc640#setup-stage-1) in the [`README`](https://github.com/ritterpa/csc640/blob/main/README.md). It adds NGINX on port 8180.
