# TASK-15 - Security And Audit Hardening

## Status

- status: `pending`
- priority: `high`
- type: `security-roadmap`

## Goal

Expand the current security baseline into a fuller application security and audit roadmap aligned with OWASP and Laravel best practices.

## Why This Task Exists

The project already has a strong base for an early Laravel application, but it still needs a more deliberate roadmap for auditability, abuse prevention, and secure operations.

## External Security References

### OWASP Input Validation Cheat Sheet

Source:

- https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html

Key takeaways:

- validate as early as possible
- use allowlists over deny lists
- apply both syntactic and semantic validation
- log high-severity validation failures for fixed-choice fields

### OWASP Logging Cheat Sheet

Source:

- https://cheatsheetseries.owasp.org/cheatsheets/Logging_Cheat_Sheet.html

Key takeaways:

- logs should support both operational and security use cases
- do not log secrets, tokens, passwords, or sensitive raw material
- protect log integrity and availability
- document what is logged and how it is monitored

### OWASP Authentication Cheat Sheet

Source:

- https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html

Key takeaways:

- log authentication failures and lockouts
- monitor abuse of auth endpoints
- prepare for stronger authentication models such as MFA

### Laravel 11 References

Sources:

- https://laravel.com/docs/11.x/authentication
- https://laravel.com/docs/11.x/authorization
- https://laravel.com/docs/11.x/validation
- https://laravel.com/docs/11.x/rate-limiting

Key takeaways:

- keep authorization server-side
- use `FormRequest` authorization hooks where possible
- centralize rate limiting behavior
- preserve framework security defaults

## Current Security Strengths In OpsArena

- mass assignment protection exists in models
- policies and a gate already exist
- login and ticket generation throttling exist
- application trace logger redacts password fields
- production environment example uses secure defaults

## Current Security Gaps In OpsArena

- validation strategy is inconsistent across controllers, Livewire, and Volt flows
- no dedicated audit log model yet
- trace logging exists, but retention and log protection policy are not documented
- no account lockout escalation strategy beyond throttling
- no CSP, security headers, or deployment-level hardening checklist yet
- no admin action audit trail for future template CRUD
- no dedicated abuse monitoring for repeated ticket generation or suspicious input patterns

## Proposed Security Workstreams

- add audit events for admin template actions
- define log retention, masking, and review rules
- normalize validation and authorization flow
- add more security-focused tests
- prepare MFA extension points
- define deployment security checklist for Ubuntu
- add structured incident-security telemetry for suspicious flows

## Acceptance Criteria

- security roadmap is documented before deeper feature growth
- future admin and scoring work must reference this task where auditability is affected

## Obsidian Links

- [[TASK-05-LOCAL-ACCESS-AND-TRACE]]
- [[TASK-06-MD-COMPLIANCE-AND-ARCHITECTURE-ALIGNMENT]]
- [[TASK-12-TESTS-QUALITY-AND-HARDENING]]
- [[TASK-13-UBUNTU-DEPLOYMENT-PREPARATION]]
