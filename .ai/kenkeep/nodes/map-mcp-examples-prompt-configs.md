---
type: map
title: Example prompt configurations
description: >-
  Eight tennis-themed mcp_prompt_config entities demonstrating message types,
  arguments, and chained completion providers.
tags:
  - mcp
  - prompts
  - config
kk_schema_version: 3
kk_id: map-mcp-examples-prompt-configs
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - map-mcp-completion-providers
  - map-mcp-examples-test-suite
kk_depends_on: []
kk_confidence: high
---
Eight `mcp_server.mcp_prompt_config.*` config entities ship in `config/install/` and appear in `prompts/list` immediately after install: `audio_coaching`, `comprehensive_lesson`, `match_strategy`, `multi_provider_prompt`, `serve_technique`, `tennis_resources`, `tennis_tip_basic`, and `test_with_args`.

They share a tennis theme purely as sample content. Each declares `dependencies.enforced.module: [mcp_server_examples]`, so the prompts are removed with the module.

**Message content types.** Each is the reference for one message shape:

- `type: text` — every prompt; `{{placeholder}}` and `{{ placeholder }}` interpolation both appear.
- `type: image` — `serve_technique`, with a base64 `data` payload and `mimeType: image/jpeg`.
- `type: audio` — `audio_coaching`, base64 `data` with `mimeType: audio/wav`.
- `type: resource` — `tennis_resources`, a nested `resource` mapping with `uri`, `mimeType`, and `text`.
- `comprehensive_lesson` combines all four in a single message.

Binary payloads are inlined as base64 in the YAML rather than referenced as files, which is what keeps the prompts installable as plain config.

Most prompts define both a `user` and an `assistant` message, so they ship a worked example response rather than a bare instruction.

**Completion wiring.** Two are worth reading first:

- `test_with_args` attaches a `static_list` provider to each argument with per-argument `configuration.values`, the reference for argument-scoped provider configuration.
- `multi_provider_prompt` chains two providers on one argument — a `static_list` followed by an `entity_query` scoped to `node`/`article` — the reference for chained completion.

Arguments use `machine_name` as the placeholder key and carry a `required` flag; `comprehensive_lesson` and `serve_technique` both include optional arguments.

When changing an argument's `static_list` values, update `McpServerExamplesFunctionalTest::assertPromptArgumentCompletions()` — it asserts the exact ordered value list for nine prompt/argument pairs.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [map-mcp-completion-providers](/map-mcp-completion-providers.md)
<!-- kk:related:end -->
