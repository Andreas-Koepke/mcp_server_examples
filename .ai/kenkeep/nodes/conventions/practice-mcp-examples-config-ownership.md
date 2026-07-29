---
type: practice
title: Examples module writes into the mcp_server config namespace
description: >-
  config/install and config/schema in this module use mcp_server.* keys, and
  hook_uninstall deletes those objects wholesale.
tags:
  - config
  - drupal
  - mcp
  - gotcha
kk_schema_version: 3
kk_id: practice-mcp-examples-config-ownership
kk_derived_from: []
kk_relates_to:
  - map-mcp-server-examples
  - map-content-type-list-resource
  - map-content-entity-resource-template
kk_depends_on: []
kk_confidence: high
---
This module ships configuration under the **`mcp_server`** namespace rather than its own. Both the install config and the schema follow that rule:

- `config/install/mcp_server.resource_providers.yml` enables `content_type_list`.
- `config/install/mcp_server.resource_template_providers.yml` enables `content_entity` with `require_canonical_url: true` and an empty `denied_entity_types`.
- `config/schema/mcp_server_examples.schema.yml` — despite its own filename — defines schema keys such as `mcp_server.completion_provider.static_list`, `mcp_server.resource_provider.content_type_list`, and `mcp_server.resource_template_provider.content_entity`.

The effect is that the example plugins are live immediately on install, with no extra configuration step.

The cost is that `mcp_server_examples_uninstall()` in `mcp_server_examples.install` deletes the whole `mcp_server.resource_providers` and `mcp_server.resource_template_providers` config objects, not only the entries this module added. Any provider registered by another module or by a site administrator is destroyed along with them.

When changing this, prefer removing only this module's own plugin entries from those config objects over deleting the objects, and add schema keys under the `mcp_server.*` namespace to match the surrounding convention.

<!-- kk:related:start -->
# Related

- Related: [map-mcp-server-examples](/map-mcp-server-examples.md)
- Related: [map-content-type-list-resource](/map-content-type-list-resource.md)
- Related: [map-content-entity-resource-template](/map-content-entity-resource-template.md)
<!-- kk:related:end -->
