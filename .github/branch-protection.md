# Branch protection for `main`

Do not apply this from an automation unless a maintainer asks. This file documents the intended protection. Live GitHub settings are changed only by running the command below.

## Settings

- Required status checks, and the branch must be up to date before merging (`strict: true`).
- One approving review.
- Block force pushes.
- Block deletion of `main`.
- Linear history is off.
- Admins are not exempt (`enforce_admins: true`).

Required check names, exactly as they appear in Actions (the job `name`, not the workflow name):

- `PHPCS (WordPress Coding Standards)`
- `PHPStan`
- `PHP 7.4 / WordPress 6.3`
- `PHP 8.3 / WordPress 7.2`
- `Playwright`
- `Plugin Check`
- `Semgrep`
- `Gitleaks`
- `Size budget`
- `Changelog`
- `Architecture docs`

`Changelog` is reported on pull requests. It passes when no plugin code changed, and when the pull request has the `no-changelog` label.

`Architecture docs` fails when structure or sensitive paths change without updating `docs/ARCHITECTURE.md` or adding an ADR, unless the pull request has the `skip-architecture-docs` label.

The latest PHPUnit job name changed from `PHP 8.3 / WordPress 7.1` to `PHP 8.3 / WordPress 7.2`. Update the required check when applying this protection.

## Command

Run this from a checkout of the repository, as someone who can administer it. It replaces the protection rule on `main`.

```bash
bin/protect-branch juanma-wp/juanma-floating-toc
```

That script is equivalent to:

```bash
gh api \
  --method PUT \
  -H "Accept: application/vnd.github+json" \
  /repos/juanma-wp/juanma-floating-toc/branches/main/protection \
  --input - <<'EOF'
{
  "required_status_checks": {
    "strict": true,
    "checks": [
      {"context": "PHPCS (WordPress Coding Standards)"},
      {"context": "PHPStan"},
      {"context": "PHP 7.4 / WordPress 6.3"},
      {"context": "PHP 8.3 / WordPress 7.2"},
      {"context": "Playwright"},
      {"context": "Plugin Check"},
      {"context": "Semgrep"},
      {"context": "Gitleaks"},
      {"context": "Size budget"},
      {"context": "Changelog"},
      {"context": "Architecture docs"}
    ]
  },
  "enforce_admins": true,
  "required_pull_request_reviews": {
    "required_approving_review_count": 1,
    "require_code_owner_reviews": false,
    "dismiss_stale_reviews": false
  },
  "restrictions": null,
  "allow_force_pushes": false,
  "allow_deletions": false,
  "required_linear_history": false
}
EOF
```

Use `bin/protect-branch juanma-wp/juanma-floating-toc --ruleset` to create a repository ruleset instead of classic branch protection.

Create the `skip-architecture-docs` label before relying on that opt-out.
