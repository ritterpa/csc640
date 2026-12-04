---
title: Checklist for a New Team Member
linkTitle: Checklist
weight: 8
---

This is the short version of the report: what I would ask you to do in your first weeks on a project. Each item links to the page that explains it and shows the evidence behind it.

1. **Find the written definition of "done".** If there is none, write ten checkable lines before you change anything. ([Process](../process/))
2. **Ask which quality attributes are measured.** Don't claim the ones that aren't. ([Quality attributes](../attributes/))
3. **Sort the hard parts:** from the problem, or from how we build it? Only the second kind is a tool problem. ([Complexity](../complexity/))
4. **Check a framework's defaults against your contract** before you rely on them. ([Languages and frameworks](../languages/))
5. **Put new code in the layer that owns the job.** If no layer owns it, discuss it first. ([Design](../design/))
6. **Run the tests after every change.** Running tests should be automated as part of the repository update. ([Testing and automation](../testing-automation/))
7. **When you fix a bug, add the test that would have caught it.** A bug isn't fixed until you have evidence of the fact. ([Testing and automation](../testing-automation/))
8. **Put a real date on every plan,** and record what changed and why. Accurate estimation is crucial to meeting deadlines, and is also one of the hardest skills to master. ([Process](../process/))

Before you trust any claim on this list, check it against [Evidence and limitations](../evidence/). Item 6 is advice this project does not fully follow yet: the tests run with one command, but no continuous integration runs them on every push.
