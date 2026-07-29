# kenkeep Index: testing

↑ Parent: [kenkeep](../index.md)

> kenkeep navigation: the injected body above is the root index node, the top-level catalog of branches and root-level leaves. Do not expect the whole knowledge base here; descend on demand. Read the root index node, pick one or more branches whose intent and tags match your task (several branches can be relevant), and read those branch `index.md` nodes. Descend further only where the task needs it, opening only the leaves you have confirmed are relevant. Follow each leaf's `relates_to` and `depends_on` cross edges to reach related leaves in other branches. You decide how deep to go per branch.

> This index only orients you; leaves hold the durable guidance. Open at least one relevant leaf before acting.

## Subfolders
_None._

## Conventions (how we build)
- Open [**Driving the MCP endpoint from functional tests**](practice-mcp-functional-test-session-protocol.md) to learn about: Functional tests must initialize an MCP session for the Mcp-Session-Id header, parse SSE responses, and rebuild routes before JSON:API reads. #testing #mcp #protocol #gotcha
- Open [**Test the plugin's own logic, not framework plumbing**](practice-mcp-test-plugin-logic-not-framework.md) to learn about: Tests here cover URI matching, payload shape, and access gating; plugin managers and config loaders are left to core's own tests. #testing #scope #convention

## Components (what exists)
- Open [**Test suite layout and conventions**](map-mcp-examples-test-suite.md) to learn about: Unit, Kernel, and Functional tests under tests/src/, all in the mcp_server_examples group with per-process isolation. #testing #phpunit #drupal

## By topic

### #testing
- Open [**Test suite layout and conventions**](map-mcp-examples-test-suite.md) — Unit, Kernel, and Functional tests under tests/src/, all in the mcp_server_examples group with per-process isolation.
- Open [**Test the plugin's own logic, not framework plumbing**](practice-mcp-test-plugin-logic-not-framework.md) — Tests here cover URI matching, payload shape, and access gating; plugin managers and config loaders are left to core's own tests.
- Open [**Driving the MCP endpoint from functional tests**](practice-mcp-functional-test-session-protocol.md) — Functional tests must initialize an MCP session for the Mcp-Session-Id header, parse SSE responses, and rebuild routes before JSON:API reads.
### #convention
- Open [**Example plugins default to enabled**](../conventions/practice-mcp-example-plugins-default-enabled.md) — Tools in this module override defaultConfiguration to set enabled TRUE so a fresh install is usable without configuration.
- Open [**Each example demonstrates exactly one contract decision**](../conventions/practice-mcp-examples-one-decision-per-example.md) — Examples are written to be read as much as run; each isolates a single decision the MCP Server contracts ask an implementer to make.
- Open [**Test the plugin's own logic, not framework plumbing**](practice-mcp-test-plugin-logic-not-framework.md) — Tests here cover URI matching, payload shape, and access gating; plugin managers and config loaders are left to core's own tests.
### #drupal
- Open [**MCP Server Examples module**](../map-mcp-server-examples.md) — Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points.
- Open [**Examples module writes into the mcp_server config namespace**](../conventions/practice-mcp-examples-config-ownership.md) — config/install and config/schema in this module use mcp_server.* keys, and hook_uninstall deletes those objects wholesale.
- Open [**Test suite layout and conventions**](map-mcp-examples-test-suite.md) — Unit, Kernel, and Functional tests under tests/src/, all in the mcp_server_examples group with per-process isolation.
### #gotcha
- Open [**Do not leave example plugins exposed in production**](../conventions/practice-mcp-examples-not-for-production.md) — Both tools ship enabled by default; a production site must disable them or restrict the module to development environments.
- Open [**Examples module writes into the mcp_server config namespace**](../conventions/practice-mcp-examples-config-ownership.md) — config/install and config/schema in this module use mcp_server.* keys, and hook_uninstall deletes those objects wholesale.
- Open [**Round-trip Label (ID) completion values through parseEntityUri**](../conventions/practice-mcp-completion-label-id-roundtrip.md) — MCP completions carry no separate submit value, so entity completions emit "Label (ID)" and the URI parser must strip the label back off.
### #mcp
- Open [**Example plugins default to enabled**](../conventions/practice-mcp-example-plugins-default-enabled.md) — Tools in this module override defaultConfiguration to set enabled TRUE so a fresh install is usable without configuration.
- Open [**MCP Server Examples module**](../map-mcp-server-examples.md) — Reference plugin implementations for the mcp_server module, covering all four MCP plugin extension points.
- Open [**Argument completion provider plugins**](../plugins/map-mcp-completion-providers.md) — The entity_query and static_list completion providers serving both prompt arguments and resource URI variables.
### #phpunit
- Open [**Test suite layout and conventions**](map-mcp-examples-test-suite.md) — Unit, Kernel, and Functional tests under tests/src/, all in the mcp_server_examples group with per-process isolation.
### #protocol
- Open [**Driving the MCP endpoint from functional tests**](practice-mcp-functional-test-session-protocol.md) — Functional tests must initialize an MCP session for the Mcp-Session-Id header, parse SSE responses, and rebuild routes before JSON:API reads.
### #scope
- Open [**Test the plugin's own logic, not framework plumbing**](practice-mcp-test-plugin-logic-not-framework.md) — Tests here cover URI matching, payload shape, and access gating; plugin managers and config loaders are left to core's own tests.