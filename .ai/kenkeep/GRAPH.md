---
schema_version: 3
nodes_hash: 'sha256:f7e3b4dbe9810706c924bcc8b215b2d1ce3dd0ee7f230a635a1fd9a864bb1b27'
node_count: 16
---
# kenkeep Graph

Total nodes: 16

## map-content-entity-resource-template

- **kind:** map
- **title:** ContentEntityResourceTemplate plugin
- **path:** plugins/map-content-entity-resource-template.md
- **tags:** mcp, resources, jsonapi, entity
- **relates_to:** map-mcp-server-examples, map-mcp-completion-providers, practice-mcp-completion-label-id-roundtrip

## map-content-type-list-resource

- **kind:** map
- **title:** ContentTypeListResource plugin
- **path:** plugins/map-content-type-list-resource.md
- **tags:** mcp, resources, node
- **relates_to:** map-mcp-server-examples, practice-mcp-examples-config-ownership

## map-mcp-completion-providers

- **kind:** map
- **title:** Argument completion provider plugins
- **path:** plugins/map-mcp-completion-providers.md
- **tags:** mcp, completion, plugins
- **relates_to:** map-mcp-server-examples, practice-mcp-completion-label-id-roundtrip, map-mcp-examples-prompt-configs

## map-mcp-example-tools

- **kind:** map
- **title:** MCP example tool plugins
- **path:** plugins/map-mcp-example-tools.md
- **tags:** mcp, tools, plugins
- **relates_to:** map-mcp-server-examples, practice-mcp-example-plugins-default-enabled

## map-mcp-examples-prompt-configs

- **kind:** map
- **title:** Example prompt configurations
- **path:** map-mcp-examples-prompt-configs.md
- **tags:** mcp, prompts, config
- **relates_to:** map-mcp-server-examples, map-mcp-completion-providers, map-mcp-examples-test-suite

## map-mcp-examples-test-suite

- **kind:** map
- **title:** Test suite layout and conventions
- **path:** testing/map-mcp-examples-test-suite.md
- **tags:** testing, phpunit, drupal
- **relates_to:** map-mcp-server-examples, practice-mcp-test-plugin-logic-not-framework, practice-mcp-functional-test-session-protocol

## map-mcp-server-examples

- **kind:** map
- **title:** MCP Server Examples module
- **path:** map-mcp-server-examples.md
- **tags:** mcp, drupal, plugins
- **relates_to:** map-mcp-example-tools, map-content-entity-resource-template, map-content-type-list-resource, map-mcp-completion-providers, map-mcp-examples-prompt-configs, map-mcp-server-permissions, map-mcp-examples-test-suite, practice-mcp-examples-config-ownership, practice-mcp-examples-not-for-production, practice-mcp-examples-one-decision-per-example

## map-mcp-server-permissions

- **kind:** map
- **title:** Permissions gating MCP access
- **path:** map-mcp-server-permissions.md
- **tags:** mcp, permissions, access
- **relates_to:** map-mcp-server-examples, map-mcp-example-tools, map-content-type-list-resource, practice-mcp-examples-not-for-production

## map-project-knowledge-base

- **kind:** map
- **title:** Project knowledge base structure
- **path:** map-project-knowledge-base.md
- **tags:** kenkeep, documentation, structure
- **relates_to:** map-mcp-server-examples

## practice-mcp-completion-label-id-roundtrip

- **kind:** practice
- **title:** Round-trip Label (ID) completion values through parseEntityUri
- **path:** conventions/practice-mcp-completion-label-id-roundtrip.md
- **tags:** mcp, completion, entity, gotcha
- **relates_to:** map-content-entity-resource-template, map-mcp-completion-providers

## practice-mcp-example-plugins-default-enabled

- **kind:** practice
- **title:** Example plugins default to enabled
- **path:** conventions/practice-mcp-example-plugins-default-enabled.md
- **tags:** mcp, plugins, convention
- **relates_to:** map-mcp-example-tools, practice-mcp-examples-config-ownership, practice-mcp-examples-not-for-production

## practice-mcp-examples-config-ownership

- **kind:** practice
- **title:** Examples module writes into the mcp_server config namespace
- **path:** conventions/practice-mcp-examples-config-ownership.md
- **tags:** config, drupal, mcp, gotcha
- **relates_to:** map-mcp-server-examples, map-content-type-list-resource, map-content-entity-resource-template

## practice-mcp-examples-not-for-production

- **kind:** practice
- **title:** Do not leave example plugins exposed in production
- **path:** conventions/practice-mcp-examples-not-for-production.md
- **tags:** mcp, security, deployment, gotcha
- **relates_to:** practice-mcp-example-plugins-default-enabled, map-mcp-example-tools, map-mcp-server-examples

## practice-mcp-examples-one-decision-per-example

- **kind:** practice
- **title:** Each example demonstrates exactly one contract decision
- **path:** conventions/practice-mcp-examples-one-decision-per-example.md
- **tags:** mcp, design, convention
- **relates_to:** map-mcp-server-examples, map-mcp-example-tools, map-mcp-completion-providers

## practice-mcp-functional-test-session-protocol

- **kind:** practice
- **title:** Driving the MCP endpoint from functional tests
- **path:** testing/practice-mcp-functional-test-session-protocol.md
- **tags:** testing, mcp, protocol, gotcha
- **relates_to:** map-mcp-examples-test-suite, map-content-entity-resource-template, practice-mcp-completion-label-id-roundtrip

## practice-mcp-test-plugin-logic-not-framework

- **kind:** practice
- **title:** Test the plugin's own logic, not framework plumbing
- **path:** testing/practice-mcp-test-plugin-logic-not-framework.md
- **tags:** testing, scope, convention
- **relates_to:** map-mcp-examples-test-suite
