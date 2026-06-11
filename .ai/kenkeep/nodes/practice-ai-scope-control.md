---
schema_version: 2
id: practice-ai-scope-control
title: AI-assisted scope control conventions
kind: practice
tags:
  - ai
  - scope
  - yagni
derived_from: []
relates_to: []
depends_on: []
confidence: medium
summary: >-
  Implement only what is explicitly requested. Do not add backwards
  compatibility unless requested.
---
When using AI-assisted planning and execution for this project, implement only what is explicitly requested. Question everything extra, avoid feature creep, and do not add backwards compatibility unless requested.

Common scope creep anti-patterns to avoid:
1. Adding extra commands or features "for completeness"
2. Creating infrastructure for future features that weren't requested
3. Building abstractions or frameworks when simple solutions suffice
4. Adding configuration options not specifically mentioned
5. Implementing error handling beyond what's necessary for the core request
6. Creating documentation or help systems unless explicitly requested

Simplicity principles: choose the most straightforward approach that meets requirements, avoid over-engineering, use readable code and standard patterns, and add external dependencies only when essential.
