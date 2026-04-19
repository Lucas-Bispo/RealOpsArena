# TASK-13 - Ubuntu Deployment Preparation

## Status

- status: `pending`
- priority: `medium`
- depends_on: `TASK-12-TESTS-QUALITY-AND-HARDENING`

## Goal

Prepare the project for stable Ubuntu server deployment with documented operational steps.

## Why This Task Exists

The development workflow is Linux-first in WSL because the production target is Ubuntu. This task formalizes the production preparation and closes the loop between local development and server delivery.

## Scope

- review production environment expectations
- update deployment documentation for Ubuntu
- review secure cookie and debug settings
- document build, migrate, seed, and cache commands
- define post-deploy validation checklist

## Acceptance Criteria

- deployment documentation is explicit and reproducible
- production environment examples are aligned with secure defaults
- Ubuntu server preparation is documented end-to-end

## Files Likely To Be Touched

- `README.md`
- `.env.production.example`
- `../WSL-UBUNTU-SERVER-WORKFLOW.md`
- operational project docs

## Obsidian Links

- [[TASK-12-TESTS-QUALITY-AND-HARDENING]]
- [[PROJECT-TASK-BACKLOG]]
