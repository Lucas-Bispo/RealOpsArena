# TASK-07 - Local Database And Auth Validation

## Status

- status: `pending`
- priority: `high`
- depends_on: `TASK-06-MD-COMPLIANCE-AND-ARCHITECTURE-ALIGNMENT`

## Goal

Make local authentication work end-to-end in WSL Ubuntu and validate the seeded users in a real browser flow.

## Why This Task Exists

The app UI is running locally, but login is blocked by invalid MySQL credentials. Until this is fixed, feature validation remains incomplete and debugging stays partially theoretical.

## Scope

- validate local MySQL access inside WSL Ubuntu
- correct `.env` database credentials or provision the expected local user/database
- run migrations and seeders successfully
- validate seeded users:
  - `admin@opsarena.local`
  - `student@opsarena.local`
- confirm login, logout, dashboard redirect, and protected routes
- keep trace logs enabled during validation

## Acceptance Criteria

- `php artisan migrate --seed` succeeds in the target local environment
- seeded users can log in successfully
- authenticated routes open without database errors
- trace log records successful auth lifecycle events

## Files Likely To Be Touched

- `.env`
- `.env.example`
- `storage/logs/application-trace.txt`
- docs that explain local setup

## Notes

- all work must be done through WSL Ubuntu
- if local database provisioning requires manual credentials, document the exact steps

## Obsidian Links

- [[TASK-05-LOCAL-ACCESS-AND-TRACE]]
- [[TASK-08-TRANSLATIONS-AND-UX-CONSISTENCY]]
