---
type: practice
title: Round-trip Label (ID) completion values through parseEntityUri
description: >-
  MCP completions carry no separate submit value, so entity completions emit
  "Label (ID)" and the URI parser must strip the label back off.
tags:
  - mcp
  - completion
  - entity
  - gotcha
kk_schema_version: 3
kk_id: practice-mcp-completion-label-id-roundtrip
kk_derived_from: []
kk_relates_to:
  - map-content-entity-resource-template
  - map-mcp-completion-providers
kk_depends_on: []
kk_confidence: high
---
The MCP completion protocol has no way to carry a display label separately from the value that gets submitted. Whatever string a completion offers is the exact string the client inserts into the argument or URI.

This module therefore uses a two-sided convention for entity completions:

- `EntityQueryCompletionProvider`, under `RESULT_FORMAT_LABEL_AND_ID`, emits each entity as `sprintf('%s (%s)', $entity->label() ?? $entity->id(), $entity->id())` — a human-readable `Label (ID)`.
- `ContentEntityResourceTemplate::parseEntityUri()` normalizes that decorated value back to a bare ID before any entity access check or load, by `rawurldecode()`-ing the final URI segment and applying `/^.+ \(([^()]*)\)$/u`.

Both sides must stay in step. If the emitted format changes, the regex must change with it; if the normalization is skipped, `storage->load()` receives the literal string `Article title (1)` and the resource silently resolves to NULL.

Normalization happens before access control, not after — `parseEntityUri()` is called at the top of both `getResourceContent()` and `checkAccess()`, so the access check always runs against the real entity ID.

The alternative format, `RESULT_FORMAT_CANONICAL_URL`, sidesteps this entirely by returning absolute canonical URLs, and is the plugin's default. `Label (ID)` is selected explicitly by `getCompletionProviders()` for the `{entity_id}` URI variable.

<!-- kk:related:start -->
# Related

- Related: [map-content-entity-resource-template](/map-content-entity-resource-template.md)
- Related: [map-mcp-completion-providers](/map-mcp-completion-providers.md)
<!-- kk:related:end -->
