---
type: practice
title: Example plugins default to enabled
description: >-
  Tools in this module override defaultConfiguration to set enabled TRUE so a
  fresh install is usable without configuration.
tags:
  - mcp
  - plugins
  - convention
kk_schema_version: 3
kk_id: practice-mcp-example-plugins-default-enabled
kk_derived_from: []
kk_relates_to:
  - map-mcp-example-tools
  - practice-mcp-examples-config-ownership
  - practice-mcp-examples-not-for-production
kk_depends_on: []
kk_confidence: high
---
Tool plugins in this module override `defaultConfiguration()` to return `['enabled' => TRUE]`. Both `EchoTool` and `ContentLookupTool` carry the same override and the same docblock rationale: a freshly installed examples module should be immediately usable without extra configuration steps.

This is a convention specific to the examples module, not to `mcp_server` plugins in general — a real-world tool should not assume it may enable itself on install.

The equivalent default for resource and resource-template providers is expressed through shipped config rather than code; see [[practice-mcp-examples-config-ownership]].

When adding a plugin here, follow the same rule so the module stays demonstrable straight after `drush en`, and keep the rationale in the docblock so the override does not read as accidental.

This default is only safe because the module is a development dependency. See [[practice-mcp-examples-not-for-production]] before installing it anywhere public.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-example-tools](/map-mcp-example-tools.md)
- Related: [practice-mcp-examples-config-ownership](/practice-mcp-examples-config-ownership.md)
<!-- kk:related:end -->
