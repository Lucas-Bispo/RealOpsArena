# TASK-10 - Realistic Ticket Evaluation Engine

## Status

- status: `pending`
- priority: `high`
- depends_on: `TASK-09-TEMPLATE-MANAGEMENT-CRUD`

## Goal

Improve ticket resolution so each scenario has richer answer data and more realistic evaluation rules.

## Why This Task Exists

The current resolution flow works, but part of it depends on generic fallback options and broad keyword matching. The project vision asks for a more realistic production-like helpdesk simulator.

## Scope

- enrich `expected_solution` structure with clearer authoring fields
- support scenario-specific options instead of generic fallback choices
- improve scoring logic for:
  - selected option
  - command quality
  - operational reasoning
- preserve answer history in `ticket_responses`
- improve feedback explanations with scenario relevance

## Acceptance Criteria

- templates can define their own answer options
- ticket detail page renders scenario-specific choices
- evaluation logic is more contextual than generic keyword-only matching
- feedback remains immediate and understandable

## Files Likely To Be Touched

- `database/seeders/TaskTemplateSeeder.php`
- `app/Services/TicketResolutionService.php`
- `resources/views/tickets/show.blade.php`
- template authoring flows

## Obsidian Links

- [[TASK-03-TICKET-RESOLUTION-AND-FEEDBACK]]
- [[TASK-11-SCORING-STATS-AND-PROGRESSION]]
