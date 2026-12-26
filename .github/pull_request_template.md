## What and why

<!-- What changed, and why it needs to change. Write for a reader who did not write the code. -->

## Suggested reading order

<!-- List the files a reviewer should open, in order, and why each one matters. -->

1.
2.
3.

## Diagram

<!-- If a request, hook, or data flow changed, add a short Mermaid diagram. Otherwise write "No flow change." -->

## Risks and what to review carefully

<!-- Call out security, compatibility, data, and rollout risks. Point to the sensitive files. -->

## How to test manually

<!-- Exact clicks or WP-CLI commands a human can run. Include WordPress and PHP versions if relevant. -->

## How tested

<!-- Commands you ran, and the WordPress / PHP versions. For front-end changes, note the theme and viewport. -->

## Changelog

<!-- Link the readme.txt Changelog edit, or say that this pull request has the `no-changelog` label and why. -->

## Screenshots

<!-- For UI changes, add before and after screenshots of the in-content TOC, the side column, and the mobile panel when those change. Remove this section if there is no UI change. -->

## Checklist

- [ ] Output is escaped, and settings or request input is sanitized and validated
- [ ] Admin actions check a nonce and `manage_options` (the Settings API counts)
- [ ] New PHP, hooks, and script handles use the `aftoc_` / `AFTOC_` prefix
- [ ] User-facing copy uses the `juanma-floating-toc` text domain
- [ ] Behavior changes include tests
- [ ] `composer check` passes
- [ ] `readme.txt` Changelog is updated, or this pull request has the `no-changelog` label
- [ ] `docs/ARCHITECTURE.md` is updated, or an ADR was added, when structure or sensitive areas changed, unless this pull request has the `skip-architecture-docs` label
- [ ] UI changes include screenshots
