---
schema_version: 2
id: practice-ai-validation-gates
title: Validation gates before marking completion
kind: practice
tags:
  - ai
  - validation
  - quality
derived_from: []
relates_to: []
depends_on: []
confidence: medium
summary: >-
  Before marking a plan as complete, verify linting, tests, task statuses, and
  self-validation steps.
---
Before marking a plan as complete, run the following validation gates:

- All linting rules must pass without errors. If no linter is configured, skip this step.
- All tests must pass successfully. If no test suite is configured, skip this step.
- Verify all tasks in the plan have `status: "completed"` in their frontmatter.
- Verify that `AGENTS.md` documentation or related documents are still correct after execution.
- Execute the **Self Validation** steps defined in the plan document. These are concrete verification procedures (e.g., Playwright browser checks, database CLI queries, screenshots) that confirm the implementation works in the real system.

Also assess whether the plan has left tech debt or created dead code. Backwards compatibility and legacy support are only tolerated if explicitly expressed by the user.

If any validation gate fails, halt execution immediately, leave the plan in the `plans/` directory for debugging, document the failure, and provide actionable next steps.
