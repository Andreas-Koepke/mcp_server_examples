---
schema_version: 2
nodes_hash: 'sha256:e3ecce7f6ffae559074815777fed5fad9a89fa63dfbec1987e94a29d51983e0d'
node_count: 5
---
# kenkeep

> kenkeep navigation: the injected body above is the root index node, the top-level catalog of branches and root-level leaves. Do not expect the whole knowledge base here; descend on demand. Read the root index node, pick one or more branches whose intent and tags match your task (several branches can be relevant), and read those branch `index.md` nodes. Descend further only where the task needs it, opening only the leaves you have confirmed are relevant. Follow each leaf's `relates_to` and `depends_on` cross edges to reach related leaves in other branches. You decide how deep to go per branch.

## Branches
_None._

## Conventions (how we build)
- Open [**AI-assisted scope control conventions**](practice-ai-scope-control.md) to learn about: Implement only what is explicitly requested. Do not add backwards compatibility unless requested. #ai #scope #yagni
- Open [**Feature branch workflow for AI plans**](practice-ai-branch-workflow.md) to learn about: Create a feature branch from main/master for each plan execution. Halt if uncommitted changes exist. #ai #git #workflow
- Open [**Validation gates before marking completion**](practice-ai-validation-gates.md) to learn about: Before marking a plan as complete, verify linting, tests, task statuses, and self-validation steps. #ai #validation #quality

## Components (what exists)
- Open [**MCP Server Examples module**](map-mcp-server-examples.md) to learn about: Example plugins for the Model Context Protocol (MCP) server integration in Drupal. #mcp #drupal #plugins
- Open [**Project knowledge base structure**](map-project-knowledge-base.md) to learn about: The project's AI-session-derived knowledge base, maintained by kenkeep under .ai/kenkeep/. #kenkeep #documentation #structure
