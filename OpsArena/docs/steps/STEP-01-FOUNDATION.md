# Step 01 - Foundation

## Goal

Create the first complete foundation of OpsArena with the agreed stack and Linux-first workflow.

## What was delivered

- Laravel 11 project created in `OpsArena/`
- Breeze installed with Livewire and Blade
- Tailwind CSS v4 configured through the official Vite plugin
- dark mode persisted in `localStorage`
- MySQL-oriented local and production environment examples
- domain schema for:
  - `users`
  - `task_templates`
  - `tickets`
  - `ticket_responses`
- enums for role, category, difficulty, and ticket status
- repository and service layer scaffold for random ticket generation
- policies and gates for template and ticket authorization
- rate limiting for registration and preparation for ticket generation
- 30 realistic AWS templates seeded in Brazilian Portuguese
- README and WSL/Ubuntu documentation

## Important implementation decisions

- Tickets snapshot template data to preserve history when templates change later.
- Repository and service abstractions were introduced now to avoid controller-driven business logic in later steps.
- A separate production environment example was created because secure cookies must be enabled in production, but local HTTP development in WSL would break otherwise.
- Node 20 was installed in WSL because Tailwind CSS v4 required a newer runtime than the existing Node 18 installation.

## Quality status

- `composer lint`: passed
- `composer analyse`: passed at PHPStan level 8

## Pending after this step

- full interactive helpdesk dashboard
- ticket generation UI
- ticket resolution flow
- admin template screens
- final database execution against a provisioned MySQL instance

## Approval checkpoint

If this step is approved, the next step should focus on the real dashboard and the first playable ticket flow.
