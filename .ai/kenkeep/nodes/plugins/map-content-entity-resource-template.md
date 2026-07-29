---
type: map
title: ContentEntityResourceTemplate plugin
description: >-
  The content_entity resource template exposing Drupal content entities as
  JSON:API-serialized MCP resources.
tags:
  - mcp
  - resources
  - jsonapi
  - entity
kk_schema_version: 3
kk_id: map-content-entity-resource-template
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - map-mcp-completion-providers
  - practice-mcp-completion-label-id-roundtrip
kk_depends_on: []
kk_confidence: high
---
`ContentEntityResourceTemplate` (`content_entity`, in `src/Plugin/ResourceTemplateProvider/`) exposes Drupal content entities as MCP resources under the URI template `drupal://entity/{entity_type}/{entity_id}` (for example `drupal://entity/node/1`). It declares `module_dependencies: ['jsonapi']`.

**Discovery.** `getResources()` walks every entity type definition and emits one resource per type that: implements `ContentEntityInterface`, has a canonical link template (when the `require_canonical_url` setting is on, the default), is not in the `denied_entity_types` deny list, and has a non-empty ID key. Resource names are namespaced as `{pluginId}__{entity_type_id}`.

**Serialization.** `getResourceContent()` resolves the JSON:API resource type, builds a `ResourceObject` and wraps it in a `JsonApiDocumentTopLevel`, then normalizes with the `api_json` format. Cache metadata is lifted off the `CacheableNormalization` before unwrapping and the loaded entity is added as a cacheable dependency, so the returned `CacheableResourceContent` carries correct invalidation. The MIME type is `application/vnd.api+json`.

**Access.** The same three gates (deny list, canonical-URL requirement, entity existence) are applied in both `getResourceContent()` and `checkAccess()`. `getResourceContent()` checks `$entity->access('view', $this->currentUser)` and returns NULL on failure; `checkAccess()` delegates to `$entity->access('view', $account, TRUE)` so cache metadata is preserved for the caller. Every failure path in `getResourceContent()` returns NULL rather than throwing.

**Completion wiring.** `getCompletionProviders()` matches the URI template and attaches an `entity_query` provider to the `{entity_id}` variable, configured with the parsed entity type and `RESULT_FORMAT_LABEL_AND_ID`.

When changing this, keep the deny-list and canonical-URL checks mirrored across `getResources()`, `getResourceContent()`, and `checkAccess()` — they are three separate copies of the same policy, and dropping one silently widens exposure.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [map-mcp-completion-providers](/map-mcp-completion-providers.md)
- Related: [practice-mcp-completion-label-id-roundtrip](/practice-mcp-completion-label-id-roundtrip.md)
<!-- kk:related:end -->
