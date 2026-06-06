# Security Policy

## Reporting a vulnerability

If you believe you have found a security vulnerability in iGig, please report it
privately — **do not open a public GitHub issue**.

Email **hello@igig.co.ke** (data-protection matters: **dpo@igig.co.ke**) with:

- a description of the issue and its potential impact,
- steps to reproduce (proof-of-concept where possible), and
- any relevant logs, URLs, or screenshots.

We will acknowledge your report, investigate, and keep you updated on remediation.
Please give us a reasonable opportunity to fix the issue before any public
disclosure, and avoid accessing or modifying other users' data while testing.

## Supported versions

Only the currently deployed `main` branch is supported. Fixes are applied to
`main` and rolled out to production; older states are not maintained.

## Dependencies

Dependency updates (Composer, npm, GitHub Actions) are tracked weekly via
Dependabot (see [`.github/dependabot.yml`](.github/dependabot.yml)).
