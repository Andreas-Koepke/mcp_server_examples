---
type: practice
title: Driving the MCP endpoint from functional tests
description: >-
  Functional tests must initialize an MCP session for the Mcp-Session-Id header,
  parse SSE responses, and rebuild routes before JSON:API reads.
tags:
  - testing
  - mcp
  - protocol
  - gotcha
kk_schema_version: 3
kk_id: practice-mcp-functional-test-session-protocol
kk_derived_from: []
kk_relates_to:
  - map-mcp-examples-test-suite
  - map-content-entity-resource-template
  - practice-mcp-completion-label-id-roundtrip
kk_depends_on: []
kk_confidence: high
---
`McpServerExamplesFunctionalTest` drives the real `/mcp` endpoint over HTTP with JSON-RPC 2.0 envelopes. Three things about that are easy to get wrong.

**Session handshake.** Every exchange starts with an `initialize` call carrying `protocolVersion`, `capabilities`, and `clientInfo`. The response returns an `Mcp-Session-Id` header, and every subsequent request must send that header back. `initializeMcpSession()` encapsulates this; each assertion group calls it to get a fresh session.

**Responses may be SSE.** The endpoint can answer either `application/json` or `text/event-stream`. `callMcp()` checks the response `Content-Type` and, for the streaming case, scans lines for the first `data: ` prefix and decodes the remainder. Reading the raw body unconditionally will fail against a streaming response.

**JSON:API routes are built lazily.** Before reading a content entity as a resource, the test calls `\Drupal::service('router.builder')->rebuild()`. JSON:API generates its per-resource-type routes during the install hook, so a content type created inside the test has no route yet and the serializer fails when it asks for one.

Requests are issued through a private `drupalPost()` helper that attaches `drupal_generate_test_ua($this->databasePrefix)` and rewinds the response stream, because the test browser's normal helpers do not cover a raw JSON-RPC POST.

The test also exercises the full completion-to-read round trip end to end: `completion/complete` on the `{nid}` variable returns `Test Node (1)`, the client `rawurlencode`s that decorated value straight into the resource URI, and `resources/read` resolves it — the client-side half of [[practice-mcp-completion-label-id-roundtrip]]. It covers `user` as well as `node`, which is what pins the entity-reference-selection behavior for entity types with no label key.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-examples-test-suite](/map-mcp-examples-test-suite.md)
- Related: [map-content-entity-resource-template](/map-content-entity-resource-template.md)
- Related: [practice-mcp-completion-label-id-roundtrip](/practice-mcp-completion-label-id-roundtrip.md)
<!-- kk:related:end -->
