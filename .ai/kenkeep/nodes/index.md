---
okf_version: '0.1'
---
# kenkeep Index

> kenkeep navigation: the injected body above is the root index node, the top-level catalog of branches and root-level leaves. Do not expect the whole knowledge base here; descend on demand. Read the root index node, pick one or more branches whose intent and tags match your task (several branches can be relevant), and read those branch `index.md` nodes. Descend further only where the task needs it, opening only the leaves you have confirmed are relevant. Follow each leaf's `relates_to` and `depends_on` cross edges to reach related leaves in other branches. You decide how deep to go per branch.

> This index only orients you; leaves hold the durable guidance. Open at least one relevant leaf before acting.

## Subfolders
- Load [`conventions/`](conventions/index.md) for more information on the rules this module holds itself to — config ownership, default-enabled plugins, production safety, and the Label (ID) completion contract; read before adding an example plugin or shipping config.
- Load [`plugins/`](plugins/index.md) for more information on the six example plugin classes and the MCP contract each one implements; read before adding, changing, or debugging a tool, resource, resource template, or completion provider.
- Load [`testing/`](testing/index.md) for more information on the Unit/Kernel/Functional test layout, what is in scope to assert, and how to drive the live MCP endpoint; read before writing or fixing a test in this module.

## Conventions (how we build)
_None yet._

## Components (what exists)
- Open [**MCP Server Examples module**](map-mcp-server-examples.md) to learn about: Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points. #mcp #drupal #plugins
- Open [**Example prompt configurations**](map-mcp-examples-prompt-configs.md) to learn about: Eight tennis-themed mcp_prompt_config entities demonstrating message types, arguments, and chained completion providers. #mcp #prompts #config
- Open [**Permissions gating MCP access**](map-mcp-server-permissions.md) to learn about: The mcp_server permission set an MCP client needs, plus the Drupal content permissions the example plugins check on top. #mcp #permissions #access
- Open [**Project knowledge base structure**](map-project-knowledge-base.md) to learn about: The project's AI-session-derived knowledge base, maintained by kenkeep under .ai/kenkeep/. #kenkeep #documentation #structure

## By topic

### #mcp
- Open [**Example plugins default to enabled**](conventions/practice-mcp-example-plugins-default-enabled.md) — Tools in this module override defaultConfiguration to set enabled TRUE so a fresh install is usable without configuration.
- Open [**MCP Server Examples module**](map-mcp-server-examples.md) — Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points.
- Open [**Argument completion provider plugins**](plugins/map-mcp-completion-providers.md) — The entity_query and static_list completion providers serving both prompt arguments and resource URI variables.
### #access
- Open [**Permissions gating MCP access**](map-mcp-server-permissions.md) — The mcp_server permission set an MCP client needs, plus the Drupal content permissions the example plugins check on top.
### #config
- Open [**Examples module writes into the mcp_server config namespace**](conventions/practice-mcp-examples-config-ownership.md) — config/install and config/schema in this module use mcp_server.* keys, and hook_uninstall deletes those objects wholesale.
- Open [**Example prompt configurations**](map-mcp-examples-prompt-configs.md) — Eight tennis-themed mcp_prompt_config entities demonstrating message types, arguments, and chained completion providers.
### #documentation
- Open [**Project knowledge base structure**](map-project-knowledge-base.md) — The project's AI-session-derived knowledge base, maintained by kenkeep under .ai/kenkeep/.
### #drupal
- Open [**MCP Server Examples module**](map-mcp-server-examples.md) — Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points.
- Open [**Examples module writes into the mcp_server config namespace**](conventions/practice-mcp-examples-config-ownership.md) — config/install and config/schema in this module use mcp_server.* keys, and hook_uninstall deletes those objects wholesale.
- Open [**Test suite layout and conventions**](testing/map-mcp-examples-test-suite.md) — Unit, Kernel, and Functional tests under tests/src/, all in the mcp_server_examples group with per-process isolation.
### #kenkeep
- Open [**Project knowledge base structure**](map-project-knowledge-base.md) — The project's AI-session-derived knowledge base, maintained by kenkeep under .ai/kenkeep/.
### #permissions
- Open [**Permissions gating MCP access**](map-mcp-server-permissions.md) — The mcp_server permission set an MCP client needs, plus the Drupal content permissions the example plugins check on top.
### #plugins
- Open [**MCP Server Examples module**](map-mcp-server-examples.md) — Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points.
- Open [**Argument completion provider plugins**](plugins/map-mcp-completion-providers.md) — The entity_query and static_list completion providers serving both prompt arguments and resource URI variables.
- Open [**MCP example tool plugins**](plugins/map-mcp-example-tools.md) — The echo and content_lookup tool plugins demonstrating the #\[Tool\] attribute and ToolPluginBase contract.
### #prompts
- Open [**Example prompt configurations**](map-mcp-examples-prompt-configs.md) — Eight tennis-themed mcp_prompt_config entities demonstrating message types, arguments, and chained completion providers.
### #structure
- Open [**Project knowledge base structure**](map-project-knowledge-base.md) — The project's AI-session-derived knowledge base, maintained by kenkeep under .ai/kenkeep/.
