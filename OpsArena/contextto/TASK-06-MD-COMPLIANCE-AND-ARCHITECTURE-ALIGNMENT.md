# TASK-06 - MD Compliance And Architecture Alignment

## Status

- status: `pending`
- priority: `high`
- depends_on: `TASK-05-LOCAL-ACCESS-AND-TRACE`

## Goal

Align the current codebase with the engineering rules declared in [projeto.md](../../projeto.md).

## Why This Task Exists

The current implementation is functionally ahead of the original phased plan, but there are still architectural deviations from the project master document. This task exists to reduce long-term technical drift before we continue adding more features.

## Scope

- review validation flows and move them to proper `FormRequest` usage where feasible
- reduce direct Eloquent access inside services and controllers where the repository contract should own the query
- verify policy and gate coverage against current routes and actions
- improve PHPDoc consistency in classes and relevant component flows
- update `README.md` and project docs after the refactor

## Acceptance Criteria

- architectural deviations against `projeto.md` are reduced and documented
- validation strategy is consistent and explicit
- repository boundaries are clearer in the service layer
- documentation reflects the final decisions

## Files Likely To Be Touched

- `app/Http/Controllers/`
- `app/Http/Requests/`
- `app/Livewire/`
- `app/Contracts/`
- `app/Repositories/`
- `app/Services/`
- `README.md`

## Notes

- do not break Breeze or Livewire flows while improving compliance
- keep code in English and user-facing messages in Portuguese

## Obsidian Links

- [[PROJECT-TASK-BACKLOG]]
- [[TASK-07-LOCAL-DATABASE-AND-AUTH-VALIDATION]]
