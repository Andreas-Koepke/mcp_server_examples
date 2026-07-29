---
type: practice
title: 'Test the plugin''s own logic, not framework plumbing'
description: >-
  Tests here cover URI matching, payload shape, and access gating; plugin
  managers and config loaders are left to core's own tests.
tags:
  - testing
  - scope
  - convention
kk_schema_version: 3
kk_id: practice-mcp-test-plugin-logic-not-framework
kk_derived_from: []
kk_relates_to:
  - map-mcp-examples-test-suite
kk_depends_on: []
kk_confidence: high
---
`ContentTypeListResourceTest` states the scoping rule in its class docblock: it only exercises the provider's own logic — URI matching, the JSON payload, and access gating — because framework plumbing such as the plugin manager and the config loader is already covered by core tests.

Apply the same line when adding tests. Assert on what this module decides:

- the exact URI a provider advertises and that any other URI yields NULL,
- the shape and ordering of the payload (`content_type_list` sorts by `id`, so `['article', 'page']` is asserted as an ordered list),
- the declared cache tags and contexts,
- who `checkAccess()` allows and denies, including the anonymous case,
- the completion-provider declaration returned for a URI template.

Do not assert that Drupal's plugin manager can instantiate a plugin, that config save-then-load returns what was saved, or that JSON:API can serialize an entity, except where a test needs those as setup.

`ResourceTemplateProviderSystemTest` is the deliberate exception: it is named a *system* test and does cover discovery and config CRUD, because the module's install-time config wiring is itself a thing this module owns.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-examples-test-suite](/map-mcp-examples-test-suite.md)
<!-- kk:related:end -->
