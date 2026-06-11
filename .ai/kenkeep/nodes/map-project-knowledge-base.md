---
schema_version: 2
id: map-project-knowledge-base
title: Project knowledge base structure
kind: map
tags:
  - kenkeep
  - documentation
  - structure
derived_from: []
relates_to: []
depends_on: []
confidence: medium
summary: >-
  The project's AI-session-derived knowledge base, maintained by kenkeep under
  .ai/kenkeep/.
---
The project maintains an AI-session-derived knowledge base under `.ai/kenkeep/`. It is built and maintained by [`kenkeep`](https://github.com/e0ipso/kenkeep).

Key directories:
- `nodes/`: knowledge nodes in nested topical folders. Each node has a `kind` of either `practice` (how we build things) or `map` (what exists in the project).
- `_sessions/`: raw captured transcripts (gitignored by default).
- `_logs/`: stream-json traces from LLM-driven runs (gitignored).
- `conflicts/`: markdown files for curator-detected contradictions.
- `ENTRY.md`: the entry catalog (whole-tree totals + top-level branch list), injected into every new AI session.
- `GRAPH.md`: full edge listing of nodes, available for the harness to read on demand.

Knowledge is added through session curation (`kk-curate`), manual addition (`kk-add`), or bootstrapping from existing docs (`kk-bootstrap`). Changes are reviewed via `git diff` and accepted by committing.
