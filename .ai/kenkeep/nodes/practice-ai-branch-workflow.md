---
schema_version: 2
id: practice-ai-branch-workflow
title: Feature branch workflow for AI plans
kind: practice
tags:
  - ai
  - git
  - workflow
derived_from: []
relates_to: []
depends_on: []
confidence: medium
summary: >-
  Create a feature branch from main/master for each plan execution. Halt if
  uncommitted changes exist.
---
When executing an AI-assisted plan, follow this branch workflow:

- From `main`/`master` with a clean working tree: create a branch named `feature/{planId}--{plan-name}` and switch to it.
- From `main`/`master` with uncommitted changes: halt with an error — do not proceed.
- Already on a feature branch: proceed without creating a new branch.
- Branch already exists: switch to it and proceed normally.

Before executing a phase, validate that all declared task dependencies (from the task's YAML frontmatter `dependencies` array) have status `completed`. If any dependency is unresolved, halt the phase and report the blocking dependencies. Confirm no tasks are marked "needs-clarification".
