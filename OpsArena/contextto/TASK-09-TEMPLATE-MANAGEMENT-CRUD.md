# TASK-09 - Template Management CRUD

## Status

- status: `pending`
- priority: `medium`
- depends_on: `TASK-08-TRANSLATIONS-AND-UX-CONSISTENCY`

## Goal

Evolve the admin templates area from a read-only catalog into a controlled management module.

## Why This Task Exists

The current admin area lists templates and filters them, but it does not yet support creation, edition, activation, or deactivation, which are needed for maintaining the simulator catalog safely.

## Scope

- create admin flows for:
  - create template
  - edit template
  - activate or deactivate template
- validate all inputs with dedicated `FormRequest` classes
- keep authorization under `TaskTemplatePolicy`
- preserve `expected_solution` structure integrity
- document the expected authoring format for templates

## Acceptance Criteria

- admin can create and update templates through the UI
- inactive templates no longer participate in random generation
- validation errors are clear and localized
- policy protection blocks non-admin access

## Files Likely To Be Touched

- `app/Http/Controllers/TemplateController.php`
- `app/Http/Requests/`
- `app/Services/`
- `app/Repositories/`
- `resources/views/templates/`

## Obsidian Links

- [[TASK-04-ADMIN-TEMPLATE-CATALOG]]
- [[TASK-10-REALISTIC-TICKET-EVALUATION-ENGINE]]
