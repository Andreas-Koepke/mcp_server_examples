---
type: map
title: Test suite layout and conventions
description: >-
  Unit, Kernel, and Functional tests under tests/src/, all in the
  mcp_server_examples group with per-process isolation.
tags:
  - testing
  - phpunit
  - drupal
kk_schema_version: 3
kk_id: map-mcp-examples-test-suite
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - practice-mcp-test-plugin-logic-not-framework
  - practice-mcp-functional-test-session-protocol
kk_depends_on: []
kk_confidence: high
---
Tests live under `tests/src/` in the standard Drupal three-way split, one file per concern:

- `Unit/EntityQueryCompletionProviderTest.php` — constructs the provider directly with mocked services. Its single test pins the non-numeric-ID path: a UUID-typed ID base field makes `canMatchEntityId()` return TRUE, and the provider must return `Example entity (550e8400-...)` without coercing the ID to an integer.
- `Kernel/ContentTypeListResourceTest.php` — resource payload, URI matching, and access gating for `content_type_list`.
- `Kernel/ResourceTemplateProviderSystemTest.php` — plugin discovery, entity-type discovery, published/unpublished access, JSON:API structure, and config CRUD for `content_entity`.
- `Functional/McpServerExamplesFunctionalTest.php` — end-to-end MCP protocol round trips over HTTP.

Shared conventions:

- Every class carries `@group mcp_server_examples`; the Unit and Kernel classes also carry the PHP attribute form `#[Group('mcp_server_examples')]`.
- Kernel and Functional classes are marked `#[RunTestsInSeparateProcesses]`, because plugin discovery and container rebuilds leak between tests otherwise.
- All test classes are `final`.
- Kernel and Functional tests expose **one** public `test*` method that calls a sequence of private `assert*` helpers, rather than many public test methods. This keeps expensive Kernel/Functional bootstraps to a single setup per class.

`ResourceTemplateProviderSystemTest::setUp()` additionally rebuilds the container and calls `clearCachedDefinitions()` on the plugin manager, which is what makes the freshly-installed example plugins discoverable inside the test.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [practice-mcp-test-plugin-logic-not-framework](/practice-mcp-test-plugin-logic-not-framework.md)
- Related: [practice-mcp-functional-test-session-protocol](/practice-mcp-functional-test-session-protocol.md)
<!-- kk:related:end -->
