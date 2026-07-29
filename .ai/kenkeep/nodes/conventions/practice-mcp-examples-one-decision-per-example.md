---
type: practice
title: Each example demonstrates exactly one contract decision
description: >-
  Examples are written to be read as much as run; each isolates a single
  decision the MCP Server contracts ask an implementer to make.
tags:
  - mcp
  - design
  - convention
kk_schema_version: 3
kk_id: practice-mcp-examples-one-decision-per-example
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - map-mcp-example-tools
  - map-mcp-completion-providers
kk_depends_on: []
kk_confidence: high
---
The module's stated design principle is that the code is meant to be read as much as run, and that each example demonstrates exactly one decision the MCP Server contracts ask you to make.

That principle explains why plugins that could have been merged are kept apart:

- `echo` versus `content_lookup` — the first isolates the minimal `#[Tool]` shape and structured `outputSchema`; the second isolates access control and entity loading. Neither is a superset of the other.
- `content_entity` versus `content_type_list` — a URI *template* over many entities versus a *provider* of one fixed concrete URI.
- `entity_query` versus `static_list` — a dynamic, access-filtered completion source versus a hardcoded one.

When adding an example here, prefer a new narrowly-scoped plugin over extending an existing one with a second concern, and keep the demonstrating comment or docblock that names which decision it illustrates. An example that demonstrates three things at once teaches none of them.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [map-mcp-example-tools](/map-mcp-example-tools.md)
- Related: [map-mcp-completion-providers](/map-mcp-completion-providers.md)
<!-- kk:related:end -->
