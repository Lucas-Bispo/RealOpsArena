# TASK-12 - Tests Quality And Hardening

## Status

- status: `pending`
- priority: `high`
- depends_on: `TASK-11-SCORING-STATS-AND-PROGRESSION`

## Goal

Raise confidence in the application through targeted automated tests and final code quality hardening.

## Why This Task Exists

The project already uses Pint and PHPStan, but functional coverage for the custom business flows is still limited. Before broader expansion or deployment, core scenarios need automated verification.

## Scope

- add feature tests for:
  - authentication
  - dashboard access
  - ticket generation
  - ticket resolution
  - admin template protection
- add unit or feature coverage for score logic where appropriate
- review rate limiting behavior
- confirm static analysis and formatting stay green

## Acceptance Criteria

- important custom flows are covered by tests
- `composer analyse` passes
- `php vendor/bin/pint --test` passes
- test suite covers at least the main user journeys

## Files Likely To Be Touched

- `tests/Feature/`
- `tests/Unit/`
- possible test helpers and factories

## Obsidian Links

- [[TASK-11-SCORING-STATS-AND-PROGRESSION]]
- [[TASK-13-UBUNTU-DEPLOYMENT-PREPARATION]]
