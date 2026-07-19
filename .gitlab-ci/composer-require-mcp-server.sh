#!/usr/bin/env bash
set -euo pipefail

# Use packages.drupal.org for dev-2.x. A VCS repo here takes priority and
# prevents Composer from resolving dev-2.x during CI.
composer require drupal/mcp_server:dev-2.x --no-update
