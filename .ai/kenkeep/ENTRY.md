---
schema_version: 3
nodes_hash: 'sha256:f7e3b4dbe9810706c924bcc8b215b2d1ce3dd0ee7f230a635a1fd9a864bb1b27'
node_count: 16
---
# kenkeep

> kenkeep navigation: the injected body above is the root index node, the top-level catalog of branches and root-level leaves. Do not expect the whole knowledge base here; descend on demand. Read the root index node, pick one or more branches whose intent and tags match your task (several branches can be relevant), and read those branch `index.md` nodes. Descend further only where the task needs it, opening only the leaves you have confirmed are relevant. Follow each leaf's `relates_to` and `depends_on` cross edges to reach related leaves in other branches. You decide how deep to go per branch.

## Branches
- Load [`conventions/`](nodes/conventions/index.md) for more information on the rules this module holds itself to — config ownership, default-enabled plugins, production safety, and the Label (ID) completion contract; read before adding an example plugin or shipping config.
- Load [`plugins/`](nodes/plugins/index.md) for more information on the six example plugin classes and the MCP contract each one implements; read before adding, changing, or debugging a tool, resource, resource template, or completion provider.
- Load [`testing/`](nodes/testing/index.md) for more information on the Unit/Kernel/Functional test layout, what is in scope to assert, and how to drive the live MCP endpoint; read before writing or fixing a test in this module.

## Components (what exists)
- Open [**MCP Server Examples module**](nodes/map-mcp-server-examples.md) to learn about: Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points. #mcp #drupal #plugins
- Open [**Example prompt configurations**](nodes/map-mcp-examples-prompt-configs.md) to learn about: Eight tennis-themed mcp_prompt_config entities demonstrating message types, arguments, and chained completion providers. #mcp #prompts #config
- Open [**Permissions gating MCP access**](nodes/map-mcp-server-permissions.md) to learn about: The mcp_server permission set an MCP client needs, plus the Drupal content permissions the example plugins check on top. #mcp #permissions #access
- Open [**Project knowledge base structure**](nodes/map-project-knowledge-base.md) to learn about: The project's AI-session-derived knowledge base, maintained by kenkeep under .ai/kenkeep/. #kenkeep #documentation #structure
