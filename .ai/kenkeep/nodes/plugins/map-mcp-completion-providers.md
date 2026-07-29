---
type: map
title: Argument completion provider plugins
description: >-
  The entity_query and static_list completion providers serving both prompt
  arguments and resource URI variables.
tags:
  - mcp
  - completion
  - plugins
kk_schema_version: 3
kk_id: map-mcp-completion-providers
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - practice-mcp-completion-label-id-roundtrip
  - map-mcp-examples-prompt-configs
kk_depends_on: []
kk_confidence: high
---
Two plugins in `src/Plugin/ArgumentCompletionProvider/` implement `ArgumentCompletionProviderBase` and its `getCompletions(string $current_value, array $configuration)` contract. They serve both prompt arguments and resource URI variables.

**`EntityQueryCompletionProvider`** (`entity_query`) is configured with an entity type, an optional bundle, and a `result_format` of either `canonical_url` (the default) or `label_and_id`. Label matching is delegated to the entity reference selection plugin (`getReferenceableEntities(..., 'CONTAINS', 10)`) rather than a hand-rolled entity query, so entity types without a label key — User in particular — get their native lookup behavior for free. Because label selection does not search IDs, the provider additionally appends the raw input as an exact ID candidate, but only when `canMatchEntityId()` confirms the value is storage-compatible (a digit check when the ID base field is of type `integer`). Results are capped at 10, filtered by `$entity->access('view')`, and — under `canonical_url` — further filtered to entities that actually have a canonical link template.

Its configuration form renders one bundle selector per entity type that has bundles, shown conditionally via `#states` keyed on `:input[name$="[entity_type]"]` so it works both standalone and as an embedded subform. `submitConfigurationForm()` deliberately rebuilds `$this->configuration` from scratch to keep the dynamic `bundle_*` form fields out of saved config.

**`StaticListCompletionProvider`** (`static_list`) returns a configured list of values, prefix-filtered by `str_starts_with()` when the current value is non-empty. Its configuration is a newline-delimited textarea, trimmed and re-indexed on submit.

Note one inconsistency between the two: `entity_query` reads the `$configuration` parameter while `static_list` reads `$this->configuration`. Both work today because `McpServerFactory::createProviderAdapter()` passes the same array into `createInstance()` and into the adapter, so the two are identical at runtime.

When changing these, remember completions are also invoked for resource URI variables, not only prompt arguments — see [[map-content-entity-resource-template]].

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [practice-mcp-completion-label-id-roundtrip](/practice-mcp-completion-label-id-roundtrip.md)
- Related: [map-mcp-examples-prompt-configs](/map-mcp-examples-prompt-configs.md)
<!-- kk:related:end -->
