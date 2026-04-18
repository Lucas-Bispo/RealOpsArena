# OpsArena

OpsArena is a realistic AWS helpdesk simulator focused on SysOps, DevOps, and DataOps training. The platform generates production-like tickets with progressive difficulty and is being built with Laravel 11, Breeze, Livewire 3, Tailwind CSS v4, and MySQL 8.

## Project status

Step 1 is complete:

- Laravel 11 project created in `OpsArena/`
- Breeze installed with Livewire
- Tailwind CSS v4 configured with persistent dark mode
- Database schema created for users, task templates, tickets, and ticket responses
- Initial architecture scaffolding created with Repository Pattern and Service Layer
- Policies, gates, rate limiting, and secure environment examples added
- 30 realistic AWS task templates seeded in Brazilian Portuguese

## Stack

- PHP 8.3+
- Laravel 11
- Laravel Breeze
- Livewire 3
- Blade
- Tailwind CSS v4
- MySQL 8.0
- Laravel Pint
- PHPStan via Larastan, level 8

## Architecture

The project follows a layered architecture designed to keep business logic out of controllers and models.

### Core principles

- SOLID applied from the first step
- Repository Pattern for persistence abstraction
- Service Layer for business rules
- Policies and Gates for authorization
- Form Request contracts for validation of custom domain actions
- Mass assignment protection in every domain model
- Dependency injection through Laravel's service container

### Current domain model

- `User`: authenticated student or admin
- `TaskTemplate`: canonical AWS scenario catalog
- `Ticket`: runtime snapshot generated for a user
- `TicketResponse`: historical attempt log per ticket

### Why tickets duplicate template data

Tickets store a copy of the selected template payload at generation time. This was chosen to preserve historical integrity:

- an admin can improve a template later without mutating past tickets
- score review remains coherent
- future audit logging and analytics can reason on the exact original challenge

### Current service container bindings

- `TaskTemplateRepositoryInterface` -> `EloquentTaskTemplateRepository`
- `TicketRepositoryInterface` -> `EloquentTicketRepository`
- `TicketGenerationServiceInterface` -> `RandomizedTicketGenerationService`

## Security baseline

Security was treated as a first-class concern from the start.

### Implemented now

- `fillable` explicitly defined in domain models
- password hashing through Laravel's `hashed` cast and `Hash`
- login throttling kept in Breeze Livewire form
- registration throttling added through named limiter
- dedicated limiter prepared for future ticket generation endpoint
- CSRF protection preserved
- SQL injection protections preserved through Eloquent and query builder
- XSS protections preserved through Blade escaping
- `SESSION_HTTP_ONLY=true` in local and production examples
- production environment example with `APP_DEBUG=false`
- production environment example with `SESSION_SECURE_COOKIE=true`
- policies and gate scaffolding for admin-only template management

### Prepared for later phases

- MFA extension point
- audit log extension point through `ticket_responses`
- role-aware admin template panel

## Directory highlights

```text
app/
├── Contracts/
│   ├── Repositories/
│   └── Services/
├── Enums/
├── Models/
├── Policies/
├── Repositories/
└── Services/

database/
├── migrations/
└── seeders/

lang/pt_BR/
```

## Database schema

### users

- `name`
- `email`
- `role` (`student` or `admin`)
- `password`
- standard verification/session fields

### task_templates

- `category`
- `difficulty`
- `aws_service`
- `title`
- `description`
- `expected_solution` JSON
- `tags` JSON
- `is_active`

### tickets

- `user_id`
- `task_template_id`
- snapshot fields: `category`, `difficulty`, `aws_service`, `title`, `description`, `expected_solution`, `tags`
- runtime fields: `status`, `attempts_count`, `score`, `time_spent_seconds`, `generated_at`, `answered_at`, `resolved_at`

### ticket_responses

- `ticket_id`
- `user_id`
- `selected_option`
- `command_text`
- `free_text_answer`
- `evaluation_metadata` JSON
- `is_correct`
- `score`
- `time_spent_seconds`
- `feedback`
- `explanation`
- `submitted_at`

## Seed data

The initial catalog contains 30 realistic AWS scenarios:

- 10 SysOps
- 10 DevOps
- 10 DataOps

Covered topics include:

- IAM and SCP
- VPC and NAT
- S3 policy exposure
- Lambda cold start
- ECS and EKS deployment failures
- CloudFormation rollback issues
- EventBridge cross-account permissions
- Athena, Glue, Redshift, EMR, DMS, OpenSearch, and MWAA operational incidents
- billing and FinOps alerts

Default seeded users:

- Admin: `admin@opsarena.local` / `Admin@123456`
- Student: `student@opsarena.local` / `Student@123456`

## Environment files

### Local

Use `.env.example` as the local base for WSL development with MySQL.

Important note:

- `SESSION_SECURE_COOKIE=false` in local because the default local workflow uses plain HTTP inside WSL
- production must use HTTPS and `SESSION_SECURE_COOKIE=true`

### Production

Use `.env.production.example` as the secure reference for Ubuntu server deployment.

## WSL and Ubuntu workflow

This repository intentionally assumes Linux-first execution.

See:

- [WSL-UBUNTU-SERVER-WORKFLOW.md](../WSL-UBUNTU-SERVER-WORKFLOW.md)

Project paths:

- Windows: `C:\Users\lukao\OneDrive\Documents\RealOpsArena`
- WSL: `/mnt/c/Users/lukao/OneDrive/Documents/RealOpsArena`
- Laravel app: `/mnt/c/Users/lukao/OneDrive/Documents/RealOpsArena/OpsArena`

## How to run in WSL Ubuntu 24.04

```bash
cd /mnt/c/Users/lukao/OneDrive/Documents/RealOpsArena/OpsArena
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve --host=0.0.0.0 --port=8000
```

## Quality commands

```bash
composer lint
composer analyse
php artisan test
```

## Frontend decisions

- Dark mode is the default visual language
- Theme preference is persisted in `localStorage` under `opsarena-theme`
- Tailwind CSS v4 is configured through the official Vite plugin approach
- The first dashboard is intentionally minimal and acts as the base shell for the real helpdesk interface planned in the next step

## Important tradeoffs already made

### Breeze + Livewire versus a heavier starter

Breeze was chosen because it keeps full code ownership and low abstraction overhead. That matters here because the project needs strong domain boundaries and future custom gameplay rules, not admin scaffolding magic.

### Repository + Service already introduced in Step 1

Even though the UI workflow is not finished yet, the domain generation path already uses repository and service abstractions. This avoids a future rewrite when ticket generation becomes interactive.

### Local `.env.example` versus production `.env.production.example`

This split exists because secure cookies should be mandatory in production, but enabling them in a plain HTTP local workflow would break authentication during development.

## Roadmap

### Step 2

- helpdesk dashboard with sidebar and statistics cards
- ticket generation UI
- my tickets listing
- ticket detail and resolution flow

### Step 3

- scoring engine refinement
- admin template management panel
- audit log foundation
- MFA preparation

### Step 4

- analytics and progression system
- difficulty balancing
- production hardening for Ubuntu deployment

## Notes for future maintainers

- Run commands from WSL, not directly from Windows PHP/Node tools, to stay aligned with the server target
- Keep business rules in services
- Keep controllers and route closures thin
- Preserve snapshot semantics in tickets
- Do not disable built-in Laravel security middleware
