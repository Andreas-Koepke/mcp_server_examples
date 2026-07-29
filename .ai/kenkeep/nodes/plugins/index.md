# kenkeep Index: plugins

↑ Parent: [kenkeep](../index.md)

> kenkeep navigation: the injected body above is the root index node, the top-level catalog of branches and root-level leaves. Do not expect the whole knowledge base here; descend on demand. Read the root index node, pick one or more branches whose intent and tags match your task (several branches can be relevant), and read those branch `index.md` nodes. Descend further only where the task needs it, opening only the leaves you have confirmed are relevant. Follow each leaf's `relates_to` and `depends_on` cross edges to reach related leaves in other branches. You decide how deep to go per branch.

> This index only orients you; leaves hold the durable guidance. Open at least one relevant leaf before acting.

## Subfolders
_None._

## Conventions (how we build)
_None yet._

## Components (what exists)
- Open [**Argument completion provider plugins**](map-mcp-completion-providers.md) to learn about: The entity_query and static_list completion providers serving both prompt arguments and resource URI variables. #mcp #completion #plugins
- Open [**MCP example tool plugins**](map-mcp-example-tools.md) to learn about: The echo and content_lookup tool plugins demonstrating the #\[Tool\] attribute and ToolPluginBase contract. #mcp #tools #plugins
- Open [**ContentEntityResourceTemplate plugin**](map-content-entity-resource-template.md) to learn about: The content_entity resource template exposing Drupal content entities as JSON:API-serialized MCP resources. #mcp #resources #jsonapi #entity
- Open [**ContentTypeListResource plugin**](map-content-type-list-resource.md) to learn about: The content_type_list resource provider exposing node content types at drupal://content-types. #mcp #resources #node

## By topic

### #mcp
- Open [**Example plugins default to enabled**](../conventions/practice-mcp-example-plugins-default-enabled.md) — Tools in this module override defaultConfiguration to set enabled TRUE so a fresh install is usable without configuration.
- Open [**MCP Server Examples module**](../map-mcp-server-examples.md) — Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points.
- Open [**Argument completion provider plugins**](map-mcp-completion-providers.md) — The entity_query and static_list completion providers serving both prompt arguments and resource URI variables.
### #plugins
- Open [**MCP Server Examples module**](../map-mcp-server-examples.md) — Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points.
- Open [**Argument completion provider plugins**](map-mcp-completion-providers.md) — The entity_query and static_list completion providers serving both prompt arguments and resource URI variables.
- Open [**MCP example tool plugins**](map-mcp-example-tools.md) — The echo and content_lookup tool plugins demonstrating the #\[Tool\] attribute and ToolPluginBase contract.
### #resources
- Open [**ContentEntityResourceTemplate plugin**](map-content-entity-resource-template.md) — The content_entity resource template exposing Drupal content entities as JSON:API-serialized MCP resources.
- Open [**ContentTypeListResource plugin**](map-content-type-list-resource.md) — The content_type_list resource provider exposing node content types at drupal://content-types.
### #completion
- Open [**Argument completion provider plugins**](map-mcp-completion-providers.md) — The entity_query and static_list completion providers serving both prompt arguments and resource URI variables.
- Open [**Round-trip Label (ID) completion values through parseEntityUri**](../conventions/practice-mcp-completion-label-id-roundtrip.md) — MCP completions carry no separate submit value, so entity completions emit "Label (ID)" and the URI parser must strip the label back off.
### #entity
- Open [**ContentEntityResourceTemplate plugin**](map-content-entity-resource-template.md) — The content_entity resource template exposing Drupal content entities as JSON:API-serialized MCP resources.
- Open [**Round-trip Label (ID) completion values through parseEntityUri**](../conventions/practice-mcp-completion-label-id-roundtrip.md) — MCP completions carry no separate submit value, so entity completions emit "Label (ID)" and the URI parser must strip the label back off.
### #jsonapi
- Open [**ContentEntityResourceTemplate plugin**](map-content-entity-resource-template.md) — The content_entity resource template exposing Drupal content entities as JSON:API-serialized MCP resources.
### #node
- Open [**ContentTypeListResource plugin**](map-content-type-list-resource.md) — The content_type_list resource provider exposing node content types at drupal://content-types.
### #tools
- Open [**MCP example tool plugins**](map-mcp-example-tools.md) — The echo and content_lookup tool plugins demonstrating the #\[Tool\] attribute and ToolPluginBase contract.