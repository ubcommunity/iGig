# Contributing to iGig

Conventions for working on the iGig marketplace, adapted from the ubcommunity
GitHub execution standards.

## Branching

```
main (protected)
├── feature/<short-description>     ← new work
├── fix/<short-description>         ← bug fixes
└── hotfix/<short-description>      ← urgent production fixes off main
```

- Never commit directly to `main`. Open a PR.
- Delete branches after merge (auto-delete is enabled).

## Commits — Conventional Commits

```
<type>(<scope>): <description>
```

- **Types:** `feat`, `fix`, `refactor`, `docs`, `chore`, `test`
- **Scopes:** `admin`, `seller`, `frontend`, `payment`, `db`, `scripts`, `ci`, `deploy`
- Subject ≤ 72 chars, imperative mood ("add" not "added"), no trailing period.
- Reference issues in the footer: `Refs: #12` / `Fixes: #12`.

Example:

```
feat(seller): add bulk-delete for services

Refs: #14
```

## Pull Requests

- Fill in the PR template.
- **Squash merge only**; linear history is enforced.
- Requires: 1 approval, CODEOWNERS review, CI green, all conversations resolved,
  branch up to date with `main`.

## Releases

| Tag | When |
|-----|------|
| `v1.0.0-rc.1` | Release candidate (staging) |
| `v1.0.0` | Production release |
| `v1.0.1` | Hotfix |
| `v1.1.0` | Feature release |

## Secrets

- **Never commit `.env`**, deploy keys, or payment credentials. They are gitignored.
- Rotate any credential that is accidentally committed.

## Local setup

See [README](README.md). Use **PHP 8.2** (Laravel 9 is not supported on PHP 8.5).
