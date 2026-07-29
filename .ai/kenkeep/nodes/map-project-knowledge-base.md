---
type: map
title: Project knowledge base structure
description: >-
  The project's AI-session-derived knowledge base, maintained by kenkeep under
  .ai/kenkeep/.
tags:
  - kenkeep
  - documentation
  - structure
kk_schema_version: 3
kk_id: map-project-knowledge-base
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
kk_depends_on: []
kk_confidence: high
---
The project maintains an AI-session-derived knowledge base under `.ai/kenkeep/`. It is built and maintained by [`kenkeep`](https://github.com/e0ipso/kenkeep).

Key paths:

- `nodes/`: knowledge leaves. Each leaf carries an OKF v3 frontmatter `type` of either `practice` (how we build things) or `map` (what exists in the project). kenkeep-owned fields are namespaced under `kk_` (`kk_id`, `kk_schema_version`, `kk_relates_to`, `kk_depends_on`, `kk_confidence`). Leaves may nest in topical folders; this repo keeps them all at the `nodes/` root.
- `FOLDER_SUMMARIES.md`: sidecar holding each topical folder's one-line descent summary.
- `_sessions/`: raw captured transcripts.
- `_logs/`: stream-json traces from LLM-driven runs.
- `ENTRY.md`: the entry catalog injected into every new AI session.
- `GRAPH.md`: full edge listing of nodes, available for the harness to read on demand.

Knowledge is added through session curation (`kk-curate`), manual addition (`kk-add`), or bootstrapping from existing docs (`kk-bootstrap`). Schema upgrades run through `kk-migrate`. Changes are reviewed via `git diff` and accepted by committing.

When changing this, verify `npx kenkeep doctor` still passes. This repo's `.gitignore` does not list `_sessions/`, `_logs/`, or `hooks/`, and the capture hooks are not installed for either harness, so `_sessions/` stays empty and `kk-curate` has no input until `npx kenkeep init --harnesses claude --upgrade` is run.
