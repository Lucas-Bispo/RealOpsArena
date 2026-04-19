# What Was Done So Far

## Infrastructure and workflow

- WSL Ubuntu 24.04 adopted as the standard development environment
- Ubuntu assumed as the standard production server target
- workflow documented in `../WSL-UBUNTU-SERVER-WORKFLOW.md`

## Application foundation

- Laravel 11 project created
- Composer dependencies installed
- Breeze installed with Livewire
- Tailwind CSS v4 configured
- dark mode implemented as the default visual direction

## Domain and architecture

- users extended with role support
- task templates created as the canonical scenario source
- tickets created as immutable snapshots for player history
- ticket responses created for attempt history and future auditability
- repository and service layers introduced from the start

## Security and quality

- mass assignment protection applied
- password hashing preserved
- rate limiting applied to login and registration baseline
- production environment example added with secure cookie guidance
- Pint passing
- PHPStan level 8 passing

## Step 2 progress

- dashboard turned into a real central de chamados
- sidebar and responsive navigation created
- filters by category and difficulty added
- stats cards backed by real ticket queries added
- random ticket generation route connected to the application service
- my tickets page created
- ticket detail base page created
- templates route placeholder created for the admin flow
- ticket response submission route added
- scoring and evaluation service added
- ticket response repository added
- immediate feedback and attempt history added to the ticket screen
- admin templates page connected to real data
- admin-only template navigation enabled
- template filtering by category, difficulty, and status added
- request tracing to text log added
- click tracing to text log added
- local auth failure diagnosed as MySQL credential issue
