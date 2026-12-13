# GitFlow — CodeSoup ACF Admin Categories

Repository: [code-soup/acf-admin-categories](https://github.com/code-soup/acf-admin-categories)

**Default branch (target):** [`develop`](https://github.com/code-soup/acf-admin-categories/tree/develop) — day-to-day PRs land here. [`master`](https://github.com/code-soup/acf-admin-categories/tree/master) is production-only (release merges and tags).

## Branches

| Branch | Purpose |
|--------|---------|
| **`develop`** | Full development tree: plugin source, `tests/`, E2E, PHPStan, CS Fixer, PHPCS, Composer dev scripts, `composer.lock`, CI workflows (except production-only checks). |
| **`release/X.Y.Z`** | Short-lived branch cut from `develop` when a version is frozen for release (version bump + changelog only). |
| **`master`** | **Production only** — runtime plugin files suitable for zip/GitHub release. No tests, no quality configs, no `.github` dev workflows. |
| **`promote/production-X.Y.Z`** | Ephemeral branch opened by CI for a **draft** PR into `master`. |

```mermaid
gitGraph
   commit id: "master (prod)"
   branch develop
   checkout develop
   commit id: "features + tooling"
   branch release/1.2.0
   checkout release/1.2.0
   commit id: "version bump"
   checkout master
   merge id: "PR merge" tag: "1.2.0"
   checkout develop
   merge id: "back-merge release"
```

## What lands on `master` (production manifest)

Copied via `bin/sync-production-tree.sh` from `bin/production-manifest.txt`:

- `includes/`, `languages/`, `assets/`
- `index.php`, `run.php`, `uninstall.php`
- `composer.json` (dev sections stripped — no `require-dev`, scripts, or test autoload)
- `LICENSE.txt`, `README.md`, `CHANGELOG.md`

Excluded (see `.deployignore`): `tests/`, `bin/`, `.github/`, `phpstan.neon`, `phpcs.xml`, `phpunit.xml.dist`, `.php-cs-fixer.dist.php`, `package.json`, `composer.lock`, `.wp-env.json`, Playwright config, `vendor/`, `node_modules/`, etc.

The plugin ships without `vendor/`; `run.php` uses the bundled PSR-4 autoloader when Composer’s vendor tree is absent.

## Day-to-day development

1. Branch feature/fix branches from **`develop`** (naming: `feature/<topic>` or `fix/<topic>`).
2. Open PRs **into `develop`** — CI runs PHPUnit, PHPStan, CS Fixer, PHPCS, and E2E.
3. After merge to `develop`, delete the feature branch when done.

## Releasing a version

1. Cut **`release/X.Y.Z`** from `develop` (bump `index.php`, `run.php`, helper fallback version, tests that assert version, and `CHANGELOG.md`).
2. Run quality locally: `composer quality` (and `composer test:e2e` when touching admin UI).
3. Merge **`release/X.Y.Z` → `develop`** when the release branch is approved.
4. Promote to production (Mr B approval required):
   - **Recommended:** Actions → **Prepare Production Release** → `source_ref`: `release/X.Y.Z`, `version`: `X.Y.Z` → opens a **draft** PR to `master`.
   - **Local:** From a clean checkout of the release ref, run  
     `bin/sync-production-tree.sh /path/to/release /path/to/output`  
     and open a manual PR replacing `master` with that tree.
5. Review the draft PR to `master` (workflow **Production tree check** must pass).
6. **Mr B merges** the draft PR — do not merge `master` without explicit release sign-off.
7. Tag the merge commit on `master` as `vX.Y.Z` and publish the GitHub release / zip (publish as a human org member so the release author is not a bot).

## CI summary

| Event | Target branch | Workflows |
|-------|----------------|-----------|
| PR / push | `develop`, `release/*` | Full **CI** (`php-quality`, `e2e`) |
| PR | `master` | **Production tree check** (`forbid-dev-paths`) |
| Manual | — | **Prepare Production Release** (draft PR to `master`) |

## GitHub repository settings

### Default branch

Set **Default branch** to **`develop`** in [Settings → General](https://github.com/code-soup/acf-admin-categories/settings) (or `gh api -X PATCH repos/code-soup/acf-admin-categories -f default_branch=develop` with an admin token).

As of the v1.1.0 follow-up, the Cursor GitHub integration received **403** on repository and branch-protection updates — Mr B or an org admin must apply the items below if not already done.

### Branch protection (recommended)

| Branch | PR required | Required checks |
|--------|-------------|-----------------|
| **`master`** | Yes | `forbid-dev-paths` (workflow **Production tree check**) |
| **`develop`** | Optional (team preference) | `php-quality`, `e2e` (workflow **CI**) |

Example checks for rulesets or classic protection:

- **develop:** contexts `php-quality`, `e2e`
- **master:** context `forbid-dev-paths`

## Current state (post v1.1.0)

| Item | Status |
|------|--------|
| **v1.1.0** on `master` | Shipped — tag `v1.1.0` at `23fcf8c` |
| **`develop`** | Tip `ce5a82b` — GitFlow tooling, tests, CI, production sync scripts |
| **`release/1.1.0`** | Removed (was identical to `develop` at `ce5a82b`) |
| **[PR #3](https://github.com/code-soup/acf-admin-categories/pull/3)** | Closed — audit fixes absorbed on `develop` / v1.1.0 line (not merged via that PR) |
| **[PR #8](https://github.com/code-soup/acf-admin-categories/pull/8)** | Closed — quality tooling superseded by `develop` / release prep (not merged via that PR) |
| Stale `cursor/*` remote branches | May still exist historically; use `feature/*` / `fix/*` for new work |

## Attribution policy

- No Cursor/AI/agent branding in commits, `Co-authored-by`, source comments, or README.
- `.deployignore` excludes `.cursor/` from production trees (editor metadata only).
- **Git history:** Some `develop` commits from the 1.1.0 prep window list author **Cursor Agent** — rewriting `develop`/`master` history is out of scope without explicit approval; all **new** commits must use human org authorship only.
- **GitHub Release v1.1.0:** Releases created through the Cursor app integration show **`cursor[bot]`** as author; GitHub does not allow changing release author after the fact. Mr B can delete and recreate the release signed in as a user (same tag/body/zip) if org branding requires it.

## Approvals (Mr B)

| Step | Approval |
|------|----------|
| Set default branch + branch protection (if not automated) | Yes |
| Merge `release/X.Y.Z` → `develop` | Yes — release candidate |
| Merge draft **production PR → `master`** | **Required** — production release |
| Rewrite git history on `master` / `develop` | **Required** if ever needed |