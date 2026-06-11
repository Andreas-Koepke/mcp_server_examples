---
schema_version: 2
id: map-mcp-server-examples
title: MCP Server Examples module
kind: map
tags:
  - mcp
  - drupal
  - plugins
derived_from: []
relates_to: []
depends_on: []
confidence: medium
summary: >-
  Example plugins for the Model Context Protocol (MCP) server integration in
  Drupal.
---
The `mcp_server_examples` module provides example plugins for the Model Context Protocol (MCP) server integration in Drupal. These plugins were extracted from the core `mcp_server` module to keep the core protocol implementation clean while providing reference implementations for common Drupal-MCP integration patterns.

The module includes the following plugin types:

- **Tools**: `EchoTool` (`echo`) echoes back an input message with an optional prefix. `ContentLookupTool` (`content_lookup`) loads a node by ID and returns its title and body text, enforcing the `access content` permission.
- **Resource Templates**: `ContentEntityResourceTemplate` (`content_entity`) exposes Drupal content entities as MCP resources via JSON:API serialization, using the URI pattern `drupal://entity/{entity_type}/{entity_id}`.
- **Resource Providers**: `ContentTypeListResource` (`content_type_list`) exposes a concrete MCP resource at `drupal://content-types` returning a JSON list of node content types.
- **Prompt Argument Completion Providers**: `EntityQueryCompletionProvider` (`entity_query`) provides autocomplete suggestions by querying Drupal entities. `StaticListCompletionProvider` (`static_list`) provides suggestions from a static hardcoded list.
- **Prompt Configurations**: Eight example prompt configurations ship via `config/install/` and are visible in `prompts/list` immediately after module install.

Once enabled, these plugins can be configured through the MCP Server UI (`mcp_server_ui` module) at `/admin/config/services/mcp-server/resource-templates`, `/admin/config/services/mcp-server/resources`, and when editing prompt arguments.
