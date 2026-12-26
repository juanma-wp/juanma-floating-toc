# ADR 0002: Align with the template quality baseline

- Status: accepted
- Date: 2026-12-26

## Context

This plugin already ran PHPCS, PHPUnit, Playwright, Plugin Check, a changelog gate, and a size budget. The shared WordPress plugin template adds agent instructions, architecture docs, PHPStan, Semgrep, Gitleaks, Plugin Check warnings as failures, and a gated release workflow.

## Decision

- Adopt the template’s Must baseline: agent docs, architecture docs and ADRs, Composer-managed PHPCS with PHPCompatibilityWP, PHPStan level 6, Semgrep, Gitleaks, Plugin Check failing on warnings, SECURITY.md, issue templates, and a `v*` release workflow.
- Keep this plugin’s existing required job names where they already protect `main`.
- Document branch protection in `.github/branch-protection.md`. Do not change live GitHub protection from this change.
- Keep Playground e2e, the size budget, and the `aftoc_` prefix.

## Consequences

- Agents have a definition of done and a living architecture map.
- Static analysis and secret scanning run in CI.
- A release tag checks version consistency before any WordPress.org deploy.
- Live required checks still need a maintainer to add PHPStan, Semgrep, Gitleaks, and Architecture docs after this lands.

## Alternatives considered

- Copy the template wholesale, including `@wordpress/scripts` and wp-env: rejected because this plugin has no block build and already has a Playground e2e setup.
- Leave Plugin Check ignoring warnings: rejected because the template treats warnings as failures.
