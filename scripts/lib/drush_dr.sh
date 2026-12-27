#!/bin/bash

# Helper Library: Run "ddev drush ..." commands on sites with Drush 15+
# Purpose: Drush 15 has no "drush" command. It adds its commands to "dr", the CLI of
#          Drupal core. Registry commands and helper scripts still call "ddev drush ...".
#          The ddev wrapper (scripts/ddev_cached.sh) sends these calls here.
#
# - Most commands have the same name, aliases and options in dr: passed unchanged.
# - pm:list, core:status and core:requirements do not exist in dr or have no JSON output.
#   PHP files from scripts/php/dr/ replace them and print the same fields as Drush 13.
# - Drush commands from contrib modules (e.g., hacked:list-projects) do not exist in dr.
#   dr returns an error for them, so the calling script must handle the failure.
#
# Environment (set by audit.sh):
#   DRUSCAN_REAL_DDEV  - path to the real ddev binary
#   DRUSCAN_SCRIPTS_DIR - path to the ./scripts directory

# --raw passes arguments to dr without another round of shell parsing.
dr_exec() {
    "$DRUSCAN_REAL_DDEV" exec --raw -- dr "$@"
}

# Usage: dr_php <php file name> [drush-style options: --name=value]
dr_php() {
    local file="${DRUSCAN_SCRIPTS_DIR}/php/dr/$1"
    shift

    local options
    options=$(printf '%s\n' "$@" | base64 | tr -d '\n')

    dr_exec php:eval "\$druscan_options = base64_decode('${options}'); $(sed '1{/^<?php/d;}' "$file")"
}

# Usage: drush_as_dr <drush command> [arguments]
drush_as_dr() {
    local command="${1:-}"

    case "$command" in
        pm:list | pm-list | pml)
            shift
            dr_php pm_list.php "$@"
            ;;
        core:status | core-status | status | st)
            shift
            dr_php status.php "$@"
            ;;
        core:requirements | core-requirements | status-report | rq)
            shift
            dr_php requirements.php "$@"
            ;;
        *)
            dr_exec "$@"
            ;;
    esac
}
