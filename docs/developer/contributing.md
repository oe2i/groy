# Contributing & Releases

## Local Setup

```bash
composer install
composer oe:ci
```

## Releases

Releases are created from `spartan` using:

```bash
composer release -- <major|minor|patch>
```

This creates an annotated semver tag, pushes it to `origin`, and creates a GitHub Release for `minor` and `major` bumps.


---

## Releases

**Workflow:**
1. Develop and commit changes on `spartan` (your permanent dev branch; `.githooks/pre-commit` automatically formats staged PHP files with Pint).
2. Run `composer oe:push-spartan` to run `oe:ci` before pushing to `spartan`.
3. Run `composer oe:release` (or `composer release`) from `spartan`—this runs CI, pushes `spartan`, merges `spartan` into `main` (your release branch), creates the tag/GitHub release on `main`, and switches back to `spartan` (or include `[release:major|minor|patch]` in a PR merged to `main` to trigger [`.github/workflows/release.yml`](../../.github/workflows/release.yml) after `CI` succeeds on `main`).
4. Publishing a GitHub Release automatically triggers [`.github/workflows/sync-spartan.yml`](../../.github/workflows/sync-spartan.yml) to rebase `spartan` onto `main` (or run `composer oe:sync-spartan-main` locally).

```bash
composer oe:release -- <major|minor|patch> [--alpha|--beta|--rc]
```

**When to use each bump:**
- **`patch`** (`v1.0.1`): Backwards-compatible bug fixes. Creates a git tag only (Composer installs it automatically).
- **`minor`** (`v1.1.0`): Backwards-compatible new features. Creates a git tag and a GitHub Release.
- **`major`** (`v2.0.0`): Breaking changes. Creates a git tag and a GitHub Release.

**Pre-release flags (optional with `major`, `minor`, or `patch`):**
- **`--alpha`** (`v1.1.0-alpha.1`): Early internal/experimental testing; unstable.
- **`--beta`** (`v1.1.0-beta.1`): Feature-complete, undergoing broader testing.
- **`--rc`** (`v1.1.0-rc.1`): Release Candidate—ready for final verification before stable release.

Pre-releases create a GitHub Release flagged as **Pre-release** (never **Latest**).

---

## CI, Commits & Push Workflow

- Run `composer oe:push-spartan` to execute `composer oe:ci` locally before pushing to `spartan`.
- Follow the commit format defined in [.gitmessage](../../.gitmessage).
