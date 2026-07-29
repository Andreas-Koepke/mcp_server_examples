---
type: map
title: MCP Server Examples module
description: >-
  Reference plugin implementations for the mcp_server module, covering all four
  MCP plugin extension points.
tags:
  - mcp
  - drupal
  - plugins
kk_schema_version: 3
kk_id: map-mcp-server-examples
kk_derived_from: []
kk_relates_to:
  - map-mcp-example-tools
  - map-content-entity-resource-template
  - map-content-type-list-resource
  - map-mcp-completion-providers
  - map-mcp-examples-prompt-configs
  - map-mcp-server-permissions
  - map-mcp-examples-test-suite
  - practice-mcp-examples-config-ownership
  - practice-mcp-examples-not-for-production
  - practice-mcp-examples-one-decision-per-example
kk_depends_on: []
kk_confidence: high
---
`mcp_server_examples` provides working reference implementations for every plugin type in the `mcp_server` plugin system. The plugins were extracted from `mcp_server` itself to keep the core protocol implementation free of Drupal-domain examples. Installing it gives a fresh site tools an AI can call, resources it can read, and prompts it can run before any custom plugin code exists.

The code is meant to be read as much as run; see [[practice-mcp-examples-one-decision-per-example]]. It is a development dependency, not a production one — see [[practice-mcp-examples-not-for-production]].

The module demonstrates all four MCP plugin extension points, one node each:

- **Tools** — see [[map-mcp-example-tools]] (`echo`, `content_lookup`).
- **Resource templates** — see [[map-content-entity-resource-template]] (`content_entity`).
- **Resource providers** — see [[map-content-type-list-resource]] (`content_type_list`).
- **Argument completion providers** — see [[map-mcp-completion-providers]] (`entity_query`, `static_list`). These serve both prompt arguments and resource URI variables, not prompts alone.

Eight example prompt configurations ship as config entities; see [[map-mcp-examples-prompt-configs]].

Module dependencies (`mcp_server_examples.info.yml`): `mcp_server:mcp_server (>=2.0.0-alpha1)`, `drupal:jsonapi`, `drupal:node`. `composer.json` requires `drupal/core ^10 || ^11` and `drupal/mcp_server ^2.0@alpha`, so MCP Server 2.x is mandatory. Individual plugins additionally declare `module_dependencies` in their attribute so `mcp_server` can skip them when a dependency is absent.

Access is gated by the `mcp_server` capability permissions plus ordinary content permissions; see [[map-mcp-server-permissions]].

Tests are covered by [[map-mcp-examples-test-suite]]. CI runs on GitLab via the Drupal Association `gitlab_templates` includes, with a `.gitlab-ci/composer-require-mcp-server.sh` `before_script` that pulls in the `mcp_server` dependency.

Once enabled, plugins are configured through the `mcp_server_ui` module — strongly recommended, since it supplies the admin forms — at `/admin/config/services/mcp-server/resource-templates` and `/admin/config/services/mcp-server/resources`, and when editing a prompt argument's completion settings.
