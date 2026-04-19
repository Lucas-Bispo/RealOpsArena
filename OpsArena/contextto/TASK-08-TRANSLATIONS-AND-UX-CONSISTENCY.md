# TASK-08 - Translations And UX Consistency

## Status

- status: `pending`
- priority: `high`
- depends_on: `TASK-07-LOCAL-DATABASE-AND-AUTH-VALIDATION`

## Goal

Make all user-facing text consistent in Brazilian Portuguese and align the UX with the product tone defined in the master document.

## Why This Task Exists

The current project still contains Breeze default strings in English, especially in profile and password recovery flows. The master document requires all user-facing text to be in Brazilian Portuguese.

## Scope

- translate remaining auth and profile screens
- review validation and status messages shown to users
- standardize button labels, headings, and help text
- keep developer-facing code, docs, and identifiers in English
- review dark theme consistency in auth and profile views

## Acceptance Criteria

- no visible English text remains in primary user flows
- login, register, profile, password reset, and dashboard use PT-BR consistently
- UX remains responsive and visually coherent

## Files Likely To Be Touched

- `resources/views/`
- `lang/pt_BR/`
- possible auth-related components

## Obsidian Links

- [[TASK-07-LOCAL-DATABASE-AND-AUTH-VALIDATION]]
- [[TASK-09-TEMPLATE-MANAGEMENT-CRUD]]
