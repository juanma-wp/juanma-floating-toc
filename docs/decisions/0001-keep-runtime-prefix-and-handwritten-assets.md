# ADR 0001: Keep the aftoc prefix and hand-written assets

- Status: accepted
- Date: 2026-12-26

## Context

Version 1.0.3 renamed the plugin slug, text domain, and main file to `juanma-floating-toc`. Existing sites already store `aftoc_settings` and may target `.aftoc` markup, `aftoc_*` filters, and the `aftoc-toc` handles. The front end is a small vanilla script and stylesheet with a size budget.

## Decision

- Keep the runtime prefix `aftoc_` / `AFTOC_`.
- Keep hand-written `assets/js/toc.js` and `assets/css/toc.css` with no compile step.
- Keep Playwright on the WordPress Playground CLI rather than requiring Docker/wp-env for end-to-end tests.
- Keep the minimum WordPress version at 6.3.

## Consequences

- Saved settings and developer customizations keep working after the rename.
- CI does not need a block build or a committed `build/` tree.
- PHPCS prefix checks and architecture docs must use `aftoc`, not the plugin slug.

## Alternatives considered

- Rename every option, hook, and CSS class to match the new slug: rejected because it would break existing sites.
- Move the front end to `@wordpress/scripts`: rejected because the current assets are small, budgeted, and have no module graph.
