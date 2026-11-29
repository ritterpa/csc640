---
marp: true
size: 4:3
paginate: true
style: |
  section { font-size: 22px; }
---

# HW4 - Stage 2 Plan

**Submission Deadline:** Dec 10, 2026

---

## Your HW4 Part 3 Submission Date

1. **When (Plan):** Dec 10, 2026
2. **When (Actual):** Nov 29, 2026
3. **Comment:** Stage 2 rebuilds the same 13 endpoints in Laravel and must pass the same 74 acceptance tests as Stage 1, both through [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh) and in Docker through [`setup.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/setup.sh).

---

## Stage 2 Milestones

### Milestone 1 Submission

1. **What:** Laravel foundation in [`code/stage2`](https://github.com/ritterpa/csc640/tree/stage2/code/stage2), started by [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh):
   - [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh) is adapted from ASE 230 [`run1-5.sh`](https://github.com/nkuase/ase230/blob/main/module2/code/1_Laravel/5.%20Bearer%20Token%20APIs/run1-5.sh), with an explanation and references.
   - [`Eloquent`](https://github.com/nkuase/ase230/blob/main/module2/pdf/2_ORM/2.%20Eloquent%20Basics.pdf) models and relationships for the five tables.
   - JWT bearer login, equivalent to [`Sanctum`](https://github.com/nkuase/ase230/blob/main/module2/pdf/1_Laravel/5-1.%20Bearer%20Token%20APIs.pdf), using the Stage 1 token contract.
   - E00–E04 pass with `--stage 2`, and Stage 1 still passes 73 of 73.
2. **When (Plan):** Nov 25, 2026
3. **When (Actual):** Nov 25, 2026
4. **Comment:** 28 of 28 E00–E04 tests pass via [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh) ([`commit dbf6b18`](https://github.com/ritterpa/csc640/commit/dbf6b18); [`results`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-milestone1-2026-11-25.txt)). The Stage 1 JWT contract keeps all tests unchanged; Sanctum tokens would fail two. A Laravel login-page redirect caused 500s on rejected tokens; fixed in [`bootstrap/app.php`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/src/bootstrap/app.php).

---

### Milestone 2 Submission

1. **What:** All 13 endpoints implemented with Laravel routes, controllers, and Eloquent, with no raw SQL. All 73 tests pass against the app started by [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh). Stage 1 and Stage 2 results are saved side by side in [`code/results/`](https://github.com/ritterpa/csc640/tree/stage2/code/results) and recorded in [`plan/acceptance.md`](https://github.com/ritterpa/csc640/blob/stage2/plan/acceptance.md).
2. **When (Plan):** Dec 2, 2026
3. **When (Actual):** Nov 27, 2026
4. **Comment:** The plan allowed for the Thanksgiving break (Nov 26–29); it finished early, during the break. 73 of 73 tests pass against the app started by [`run.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/stage2/run.sh) ([`commit c5b58b1`](https://github.com/ritterpa/csc640/commit/c5b58b1); [`results`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-milestone2-2026-11-27.txt)). Afterward, a SOLID review led to refactors, each its own commit with saved results (see [`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/stage2/plan/stage2_evaluation.md)).

---

### Milestone 3 Submission

1. **What:** Docker environment:
   - A [`Dockerfile`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/app/Dockerfile) and [`docker-compose.yml`](https://github.com/ritterpa/csc640/blob/stage2/docker-compose.yml) run the Laravel app with MySQL.
   - [`setup.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/setup.sh) builds and starts everything.
   - All 74 tests pass against the container.
2. **When (Plan):** Dec 5, 2026
3. **When (Actual):** Nov 27, 2026
4. **Comment:** Uses ASE 230 [`module 3`](https://github.com/nkuase/ase230/tree/main/module3). Finished early, right after Milestone 2 ([`commit 0ecf6e4`](https://github.com/ritterpa/csc640/commit/0ecf6e4)): 73 of 73 tests passed in the container, the suite size then ([`results`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-docker-2026-11-27.txt)). Changes from the plan are on the next slide.

---

### Milestone 3: Changes from the Plan

- Instead of a container target in the test runner, [`code/docker/test.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/test.sh) runs [`setup.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/docker/setup.sh) and then the same [`acceptance.sh`](https://github.com/ritterpa/csc640/blob/stage2/code/tests/acceptance.sh) against the container.
- Stage 1 was added to the stack ([`commit 8e62c35`](https://github.com/ritterpa/csc640/commit/8e62c35)), so both stages are tested the same way against one database.
- Test E08-S2 was added for a bug fixed in both stages, so the suite has 74 tests. Both stages pass 74 of 74 on PHP 8.5 ([`commit 39b09b1`](https://github.com/ritterpa/csc640/commit/39b09b1); results for [`Stage 1`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage1-docker-2026-11-28.txt) and [`Stage 2`](https://github.com/ritterpa/csc640/blob/stage2/code/results/stage2-docker-2026-11-28.txt)).

---

### Milestone 4 Submission

1. **What:** Documentation and publication:
   - A [`Hugo`](https://github.com/nkuase/ase230/blob/main/module3/pdf/2_Hugo/2.%20Getting%20Started%20with%20Hugo.pdf) tutorial in [`presentation/site`](https://github.com/ritterpa/csc640/tree/stage2/presentation/site), adapted from the [`Stage 1 tutorial`](https://github.com/ritterpa/csc640/blob/stage2/presentation/stage1-tutorial.md), with the API, setup, run, and test instructions, and examples.
   - [`GitHub Actions`](https://github.com/ritterpa/csc640/blob/stage2/.github/workflows/hugo.yml) builds and publishes it to [`GitHub Pages`](https://github.com/nkuase/ase230/blob/main/module3/pdf/3_Github_io/4.%20Github_io_Hugo_Deployment.pdf) on every push.
   - [`comparison.md`](https://github.com/ritterpa/csc640/blob/stage2/presentation/comparison.md) in [`presentation/`](https://github.com/ritterpa/csc640/tree/stage2/presentation), linking to both stages' results.
   - [`README`](https://github.com/ritterpa/csc640/blob/stage2/README.md) Stage 2 sections, [`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/stage2/plan/stage2_evaluation.md), and a [`stage2`](https://github.com/ritterpa/csc640/releases/tag/stage2) tag.
2. **When (Plan):** Dec 8, 2026
3. **When (Actual):** Nov 29, 2026
4. **Comment:** Finished early, on Nov 28–29: the Hugo site is live at [`ritterpa.github.io/csc640`](https://ritterpa.github.io/csc640/) ([`commit dab54f2`](https://github.com/ritterpa/csc640/commit/dab54f2)), plus [`comparison.md`](https://github.com/ritterpa/csc640/blob/stage2/presentation/comparison.md) ([`3754c99`](https://github.com/ritterpa/csc640/commit/3754c99)), the [`README`](https://github.com/ritterpa/csc640/blob/stage2/README.md) sections ([`d6cee88`](https://github.com/ritterpa/csc640/commit/d6cee88)), and [`stage2_evaluation.md`](https://github.com/ritterpa/csc640/blob/stage2/plan/stage2_evaluation.md) ([`948f2e5`](https://github.com/ritterpa/csc640/commit/948f2e5)). All slides were checked in Marp ([`df01c98`](https://github.com/ritterpa/csc640/commit/df01c98)). [`comparison.md`](https://github.com/ritterpa/csc640/blob/stage2/presentation/comparison.md) is reused in HW5 by linking to it, not copying it.
