---
type: practice
title: Do not leave example plugins exposed in production
description: >-
  Both tools ship enabled by default; a production site must disable them or
  restrict the module to development environments.
tags:
  - mcp
  - security
  - deployment
  - gotcha
kk_schema_version: 3
kk_id: practice-mcp-examples-not-for-production
kk_derived_from: []
kk_relates_to:
  - practice-mcp-example-plugins-default-enabled
  - map-mcp-example-tools
  - map-mcp-server-examples
kk_depends_on: []
kk_confidence: high
---
This module exists to be readable and immediately demonstrable, which means it ships plugins turned on. The `echo` and `content_lookup` tools both default to enabled, and `content_entity` plus `content_type_list` are activated by shipped install config.

The project page states the consequence directly: a production site should not expose example plugins by default. Enabling `mcp_server_examples` on a public site hands any MCP client that clears the `access mcp server *` permissions a working node-lookup tool and a JSON:API read path over every content entity type with a canonical URL.

Treat the module as a development and reference dependency. On any environment that is not purely local, either leave it uninstalled, or disable the individual plugins through the MCP Server UI after install.

When changing this, do not add new example plugins that reach further into site data without re-reading this constraint — `content_entity` already exposes every content entity type that is not explicitly deny-listed.

<!-- kk:related:start -->
# Related

- Related: [practice-mcp-example-plugins-default-enabled](/practice-mcp-example-plugins-default-enabled.md)
- Related: [map-mcp-example-tools](/map-mcp-example-tools.md)
- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
<!-- kk:related:end -->
