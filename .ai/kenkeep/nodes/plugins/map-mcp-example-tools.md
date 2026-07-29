---
type: map
title: MCP example tool plugins
description: >-
  The echo and content_lookup tool plugins demonstrating the #[Tool] attribute
  and ToolPluginBase contract.
tags:
  - mcp
  - tools
  - plugins
kk_schema_version: 3
kk_id: map-mcp-example-tools
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - practice-mcp-example-plugins-default-enabled
kk_depends_on: []
kk_confidence: high
---
Two tool plugins in `src/Plugin/Tool/` demonstrate the `#[Tool]` attribute and the `ToolPluginBase` contract from `mcp_server`.

**`EchoTool`** (`echo`) returns the input `message`, optionally prefixed by `prefix` as `"$prefix: $message"`. It is the only plugin in the module that declares an `outputSchema` alongside its `inputSchema`, making it the reference for structured tool output. It has no service dependencies and no `checkAccess()` override, so access falls back to the base class.

**`ContentLookupTool`** (`content_lookup`) loads a node by integer `node_id` and returns its title and body. It declares `module_dependencies: ['node']`, gates on the `access content` permission in `checkAccess()`, and separately re-checks per-node `view` access inside `execute()` before returning content. A missing node and a denied node both return `success: FALSE` with a message rather than throwing.

Both tools declare the MCP behavioral hints `readOnly: TRUE`, `destructive: FALSE`, `idempotent: TRUE`, `openWorld: FALSE`.

Every execute() return uses the same envelope: `['success' => bool, 'message' => string, 'data' => array]`.

When changing these, keep the permission check in `checkAccess()` and the per-entity access check in `execute()` both in place — the first gates tool visibility, the second gates the individual record.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [practice-mcp-example-plugins-default-enabled](/practice-mcp-example-plugins-default-enabled.md)
<!-- kk:related:end -->
