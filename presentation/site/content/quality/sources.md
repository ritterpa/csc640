---
title: Sources and AI Assistance
linkTitle: Sources
weight: 9
---

## Course material

The ideas on these pages come from the CSC 640 material in [`nkuase/csc640`](https://github.com/nkuase/csc640). Page numbers are PDF pages, as a PDF viewer shows them.

| File | Pages cited | Used on |
|---|---|---|
| [`csc640_talk.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/0%20%20csc640_talk.pdf) | 14 (Brooks: complexity); 19–22 (ISO/IEC 25010, maintainability first); 43 (learn early); 50 (high-level tools, automation); 57 (continuous integration); 60–63 (modules, interfaces, information hiding); 66–72 (languages, TypeScript, React, Laravel, what tools do not do); 76 (conventions) | [Attributes](../attributes/), [Complexity](../complexity/), [Languages](../languages/), [Process](../process/), [Design](../design/), [Testing](../testing-automation/) |
| [`csc640_story_telling.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/1%20%20csc640_story_telling.pdf) | 4 (software engineering as managing complexity); 10–11 (what complexity is, its three sources); 25 (High-Quality Software Product); 29 (the five mechanisms); 30 (specified, measured, verified); 36–38 (building little by little, the plan as a shared picture); 41 (design limits the impact of change); 42–44 (automation and its limits); 47–48 (SOLID, KISS); 50 (No Surprises) | [Overview](../), [Attributes](../attributes/), [Complexity](../complexity/), [Process](../process/), [Design](../design/), [Testing](../testing-automation/) |
| [`csc640_assignments.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/1%20High%20Quality%20Software/2%20csc640_assignments.pdf) | 13 (criteria first); 15 (the same tests unchanged; approved changes; what passing tests prove); 18 (the design change chain) | [Attributes](../attributes/), [Process](../process/), [Design](../design/), [Testing](../testing-automation/) |
| [`todo-app.pdf`](https://github.com/nkuase/csc640/blob/main/pdf/2%20High%20level%20languages%20-%20Todo%20app/todo-app.pdf) | 18 (`as` is an assertion); 22, 34 (costs of TypeScript and React); 45 (abstraction from low-level details) | [Complexity](../complexity/), [Languages](../languages/) |

HW4 itself was built from ASE 230 ([`nkuase/ase230`](https://github.com/nkuase/ase230)): Module 1 for Stage 1's PHP and MySQL, Module 2 for Laravel, and Module 3 for Docker, Hugo, and GitHub Pages. The README's [References](https://github.com/ritterpa/csc640#references) section lists the file and page for each part.

## Other sources

These are cited through the course material, which quotes them:

- F. P. Brooks, "No Silver Bullet: Essence and Accidents of Software Engineering" (1986): complexity as an essential property of software, and the split into two kinds ([Complexity](../complexity/)).
- ISO/IEC 25010, the product quality model ([Quality attributes](../attributes/)).
- D. L. Parnas, "On the Criteria to Be Used in Decomposing Systems into Modules" (1972): information hiding ([Design](../design/)).

The evidence is my own work: HW3 ([`ritterpa/640hw3`](https://github.com/ritterpa/640hw3)) and HW4 ([`ritterpa/csc640`](https://github.com/ritterpa/csc640)), including the HW4 [comparison](https://github.com/ritterpa/csc640/blob/main/presentation/comparison.md).

## AI assistance

I used Claude Code (Anthropic) as an agent in this repository for HW5, the same way as for HW4 Stage 2 (described in the README's [AI Assistance](https://github.com/ritterpa/csc640#ai-assistance) section). Claude Code:

- read the course PDFs and found the page for each idea cited here;
- drafted the plan ([`HW5_plan.md`](https://github.com/ritterpa/csc640/blob/main/plan/HW5_plan.md)), these report pages, and the [presentation](https://github.com/ritterpa/csc640/blob/main/presentation/quality-software.md);
- checked every number, commit, and date against the repositories and the saved test results, and checked that every link works.

What I did:

- chose the structure: one idea, the evidence, the tradeoffs, and my take on every page;
- chose plain names for Brooks's two kinds of complexity, because "accidental" reads as "a mistake";
- revised the checklist in my own words;
- reviewed every page and slide, and decided what was committed.

In HW4, Claude Code also analyzed Stage 2 against SOLID and wrote the fixes I chose ([Design](../design/)). No other person reviewed this report before submission. I am responsible for everything in it.
