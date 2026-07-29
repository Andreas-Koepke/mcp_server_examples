---
type: map
title: ContentTypeListResource plugin
description: >-
  The content_type_list resource provider exposing node content types at
  drupal://content-types.
tags:
  - mcp
  - resources
  - node
kk_schema_version: 3
kk_id: map-content-type-list-resource
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - practice-mcp-examples-config-ownership
kk_depends_on: []
kk_confidence: high
---
`ContentTypeListResource` (`content_type_list`, in `src/Plugin/ResourceProvider/`) extends `ResourceProviderBase` and exposes a single concrete MCP resource — not a template — at the fixed URI `drupal://content-types`. It declares `module_dependencies: ['node']`.

The resource returns `application/json`: a list of `{id, label, description}` for every `node_type` config entity on the site, sorted by `id` via `strcmp` so output is stable across requests. A content type with no description yields an empty string rather than NULL.

It is the module's reference for a provider that advertises one fixed URI: both `getResourceContent()` and `checkAccess()` short-circuit when `$uri` does not equal the `self::URI` constant.

Cacheability is declared explicitly rather than inherited: content carries the `node_type_list` cache tag with a `user.permissions` context, and `checkAccess()` gates on the `access content` permission with the `node_type_list` tag and a `user` context.

When changing this, note the two cache contexts are deliberately different granularities (`user.permissions` on content, `user` on access) — narrow the access context to `user.permissions` only if you have confirmed no per-user variation beyond permissions.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [practice-mcp-examples-config-ownership](/practice-mcp-examples-config-ownership.md)
<!-- kk:related:end -->
