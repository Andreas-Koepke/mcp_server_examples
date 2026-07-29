---
type: map
title: Permissions gating MCP access
description: >-
  The mcp_server permission set an MCP client needs, plus the Drupal content
  permissions the example plugins check on top.
tags:
  - mcp
  - permissions
  - access
kk_schema_version: 3
kk_id: map-mcp-server-permissions
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - map-mcp-example-tools
  - map-content-type-list-resource
  - practice-mcp-examples-not-for-production
kk_depends_on: []
kk_confidence: high
---
Reaching an example plugin requires clearing two independent layers.

**Layer one — `mcp_server` capability permissions.** The functional test grants these to the anonymous role to exercise the endpoint end to end:

- `access mcp server` — the `/mcp` endpoint itself
- `access mcp server resources` — `resources/read` and friends
- `access mcp server prompts` — `prompts/list`
- `access mcp server tools` — `tools/list` and tool invocation

**Layer two — ordinary Drupal permissions checked by the plugins themselves.**

- `access content` — required by `ContentLookupTool::checkAccess()` and by `ContentTypeListResource::checkAccess()`.
- `access user profiles` — needed to read or complete `user` resources through `content_entity`.
- Per-entity `view` access — checked on the loaded entity in addition to any permission, so node grants and unpublished status still apply. `ResourceTemplateProviderSystemTest` pins this: anonymous reaches a published node, is denied an unpublished one, and a role with `bypass node access` reaches both.

Granting the layer-one permissions alone exposes nothing by itself; granting them together with `access content` on a public site is what makes [[practice-mcp-examples-not-for-production]] matter.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [map-mcp-example-tools](/map-mcp-example-tools.md)
- Related: [map-content-type-list-resource](/map-content-type-list-resource.md)
- Related: [practice-mcp-examples-not-for-production](/practice-mcp-examples-not-for-production.md)
<!-- kk:related:end -->
