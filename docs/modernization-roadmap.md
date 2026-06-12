# SlightPHP Modernization Roadmap

This roadmap keeps the original goal of SlightPHP intact: a tiny dispatching core with practical plugins. The upgrade path should be incremental, reviewable, and compatible with existing sample applications.

## Repository Policy

- Keep the upstream history intact and work from a fork.
- Do not commit locally installed Composer dependencies under `vendor/`.
- Treat this repository as a framework/library package, so `composer.lock` is a local install artifact unless a future decision turns the samples into a standalone application.
- Prefer small pull requests that can be reviewed independently by the upstream maintainer.

## Phase 0: Project Hygiene

- Add a local development `Makefile` for running samples.
- Refresh the sample homepage so contributors can understand the framework quickly.
- Document the modernization plan before touching core behavior.
- Add ignore rules for local server logs, generated template caches, screenshots, and Composer install artifacts.

## Phase 1: Compatibility Baseline

- Run the current samples on modern PHP and record warnings.
- Add a minimal syntax and smoke-test workflow.
- Fix PHP 8.x deprecations without changing public routing behavior.
- Preserve current `SlightPHP::run()`, `setAppDir()`, default zone/page/entry, aliases, and split-flag behavior.

## Upgrade Status

| Area | Status | Notes |
| --- | --- | --- |
| Runtime compatibility | Not started | PHP 8.x warnings and deprecated cleanup still need a dedicated pass. |
| HTTP layer | Not started | PSR-7/PSR-15 adapters are planned but not implemented. |
| Package architecture | Not started | Composer/PSR-4 cleanup is intentionally separate from behavior changes. |
| Developer experience | Started | Local `Makefile`, refreshed homepage, and design QA notes exist. |
| Database / Cache | Initial done | Connection pooling, Query Builder, PSR-16-style cache facade, docs, and local benchmark are implemented. Further backend-specific tuning can be separate. |
| Security | Not started | Middleware and validation helpers are still pending. |
| Testing / CI | Started | Local DB/cache benchmark script exists; CI is still pending. |
| Async / Services | Not started | Workerman/Swoole examples are still pending. |

## Phase 2: Composer And Autoloading

- Move toward PSR-4 autoloading for framework and plugins.
- Keep compatibility shims for existing class names such as `STpl`, `SDb`, and `SRoute`.
- Decide whether the historical tracked `vendor/` files should be removed in a dedicated cleanup pull request.
- Split optional plugins only after the core package still works by itself.

## Phase 3: HTTP Foundation

- Introduce request and response objects behind the existing API.
- Add PSR-7 and PSR-15 compatibility adapters.
- Keep legacy page classes working while enabling middleware for new projects.
- Standardize headers, cookies, redirects, JSON responses, and content negotiation.

## Phase 4: Developer Experience

- Add modern error pages for development mode.
- Add PSR-3 logging support and richer context in errors.
- Provide CLI helpers for serving samples, creating pages, and checking routes.
- Add static analysis and coding-standard tooling after compatibility tests exist.

## Phase 5: Security And Data Layer

- Add CSRF, secure headers, rate limiting, and input validation helpers.
- Modernize database access around PDO while keeping current configuration files readable.
- Add cache abstraction compatible with PSR-16.
- Review old third-party plugin code for security and maintenance risk.

## Phase 6: Async And Services

- Keep the core synchronous by default.
- Add first-class examples for Workerman or Swoole integration.
- Introduce queue, event, and worker abstractions only where they do not complicate the tiny-core model.

## Pull Request Strategy

1. Fork the upstream repository to the user account.
2. Push this documentation and homepage refresh as a first low-risk branch.
3. Open future branches by phase: compatibility fixes first, then autoloading, then HTTP abstractions.
4. Avoid mixing vendor cleanup, code style churn, and behavior changes in the same pull request.
