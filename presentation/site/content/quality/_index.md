---
title: Building Quality Software
linkTitle: Quality Software
weight: 3
cascade:
  type: docs
---

This report is for a new member of my team. The rest of this site explains how to **run and use** the InfraLogging API. This section explains how to **build software of high quality**, using two of my CSC 640 projects as the evidence:

- **HW3** ([`ritterpa/640hw3`](https://github.com/ritterpa/640hw3)): one Todo app built three times, in JavaScript, then TypeScript, then React with TypeScript.
- **HW4** ([`ritterpa/csc640`](https://github.com/ritterpa/csc640), this site): one REST API with 13 endpoints, built twice, in raw PHP (Stage 1) and in Laravel (Stage 2). Both builds pass the same 74 acceptance tests unchanged.

Each project did the same work twice at different levels of abstraction, which shows what a higher-level tool actually changes and what it costs.

## What I mean by quality software

The course defines a High-Quality Software Product as one that "consistently meets user expectations while balancing quality attributes such as reliability, security, maintainability, and efficiency throughout its lifecycle", delivered on time and within budget ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 25).


My short version: **quality software does what was agreed, keeps doing it, and can be changed without fear.** The first part needs a written agreement on what "done" means. The second needs evidence, not confidence. The third is what separates software that lasts from software that gets rewritten. In the HW4 project, the part that made the second build trustworthy was not the new tool. It was that the expected behavior was written down and checked automatically before and after every change.

## The one idea behind every page

Software engineering is "managing complexity to deliver useful, maintainable software under time, budget, and team constraints" ([`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf), p. 4). Complexity is the enemy. Quality is what is left when complexity is kept under control. The course names five ways to keep it under control (p. 29), and this report follows them:

| Mechanism | What it manages | Where it is covered |
|---|---|---|
| Specify quality early | What "good" means, agreed before building | [Quality attributes](attributes) |
| Learn early | Unknowns found while they are still cheap | [Process](process) |
| Process | Complexity over time | [Process](process) |
| Design | Complexity in structure | [Design](design) |
| Automation | Repetitive work, done by machines | [Languages and frameworks](languages); [Testing and automation](testing-automation) |

[Complexity](complexity) explains the enemy itself, and why a better tool removes only part of it.

## How each page is organized

Every page has the same four parts, so you can skip to the one you need:

1. **The idea**, from the course material, in my words.
2. **The evidence** from HW3 and HW4, linked to the actual criteria, test results, and commits.
3. **Tradeoffs and limitations**: what it cost, and what the evidence does *not* prove.
4. **My take**: what I learned, and what I would tell you to do.

## Reading path

{{% steps %}}

### Start with what quality means

[Quality attributes](attributes) lists the attributes that mattered in these projects, why each one matters, and how each was (or was not) measured.

### Then see what makes it hard

[Complexity](complexity) separates the complexity that comes from the problem from the complexity that comes from how it is built, using HW3's three Todo apps and HW4's two stages.

### Then see how it is built

[Languages and frameworks](languages) shows what TypeScript, React, and Laravel took over and what they cost. [Process](process) shows how a contract written first, small milestones, and recorded plan changes kept two rebuilds safe. [Design](design) traces one change through the code to show what good structure limits. [Testing and automation](testing-automation) shows what one test suite for two stages proved, and the bug it missed.

### Then check the evidence

[Evidence and limitations](evidence) puts every claim next to the link that proves it, and lists everything the evidence does not show.

### Then keep the checklist

[Checklist](checklist) is the short version: eight things to do in your first weeks on a project, each linked to the page behind it.

{{% /steps %}}

[Sources and AI assistance](sources) lists the course material by file and page, and what AI did and did not write. There is also a [presentation](https://github.com/ritterpa/csc640/blob/main/presentation/quality-software.md) of this report ([PDF](https://github.com/ritterpa/csc640/blob/main/presentation/quality-software.pdf)).

The [Stage 1 vs. Stage 2 comparison](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md) from HW4 sums up what Laravel and Docker automated and what they cost. This report links to it instead of repeating it.
