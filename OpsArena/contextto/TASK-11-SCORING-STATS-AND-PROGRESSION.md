# TASK-11 - Scoring Stats And Progression

## Status

- status: `pending`
- priority: `medium`
- depends_on: `TASK-10-REALISTIC-TICKET-EVALUATION-ENGINE`

## Goal

Turn the current score and counters into a clearer progression system aligned with the simulator concept.

## Why This Task Exists

The dashboard already shows early stats, but the master document points toward a gamified training experience with meaningful progression and historical insight.

## Scope

- refine dashboard metrics
- define progression levels with clearer business rules
- review accuracy calculations and response history summaries
- improve ticket statistics for:
  - open tickets
  - solved today
  - accuracy rate
  - current level
- document score semantics for maintainers

## Acceptance Criteria

- dashboard metrics are trustworthy and consistent
- progression rules are explicit in code and docs
- stats reflect real ticket and response history

## Files Likely To Be Touched

- `app/Services/DashboardService.php`
- `resources/views/dashboard.blade.php`
- docs for score and progression rules

## Obsidian Links

- [[TASK-02-DASHBOARD-AND-TICKETS]]
- [[TASK-12-TESTS-QUALITY-AND-HARDENING]]
