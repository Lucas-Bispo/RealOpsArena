# Task 03 Ticket Resolution And Feedback

## Task objective

Turn the ticket detail page into a playable operational exercise with answer submission, persistence, evaluation, score, and immediate feedback.

## Delivered in this task

- ticket response controller
- ticket response repository
- ticket resolution service
- route for answer submission
- ticket runtime update after each attempt
- score calculation based on option choice and keyword matching
- immediate feedback after submission
- response history shown on the ticket page
- lock behavior when ticket becomes resolved or failed

## Technical notes

- controllers remain thin and delegate scoring to the service layer
- persistence logic stays inside repositories
- ticket status now evolves through `open`, `in_review`, `resolved`, and `failed`
- evaluation metadata is stored for future audit and coaching features

## Validation

- `php vendor/bin/pint` passed
- `composer analyse` passed

## Next recommended slice

- build the admin templates listing and management flow
- enrich expected solution structures with richer answer options
- improve progression and scoring heuristics
