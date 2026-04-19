# TASK-14 - External Benchmark And Product Enrichment

## Status

- status: `pending`
- priority: `high`
- type: `research-and-product-strategy`

## Goal

Use real external references to make OpsArena more complete, credible, and differentiated as an AWS operations training simulator.

## Why This Task Exists

The project already has a good functional base, but it can become much stronger if its product decisions borrow proven ideas from real incident training and cloud-skills platforms.

## Research Summary

### Reference 1 - AWS GameDay

Source:

- https://aws.amazon.com/gameday/
- https://aws.amazon.com/buildon/gameday/

What matters for OpsArena:

- gamified and team-based technical problem solving
- realistic, open-ended, non-prescriptive scenarios
- room for ambiguity instead of only linear right-or-wrong flows
- emphasis on learning by doing in a risk-free environment

### Reference 2 - AWS Well-Architected Operational Excellence

Source:

- https://docs.aws.amazon.com/wellarchitected/latest/operational-excellence-pillar/operational-excellence.html

What matters for OpsArena:

- observability for actionable insights
- frequent refinement of procedures
- anticipation of failure through simulation
- learning from operational events
- using gamification to share best practices

### Reference 3 - AWS Well-Architected Reliability

Source:

- https://docs.aws.amazon.com/wellarchitected/latest/reliability-pillar/reliability.html

What matters for OpsArena:

- change management
- failure management
- reliability-oriented scenario design
- realistic lifecycle treatment of incidents

### Reference 4 - AWS Skill Builder Lab Tutorials

Source:

- https://aws.amazon.com/blogs/training-and-certification/introducing-lab-tutorials-on-aws-skill-builder/

What matters for OpsArena:

- practical hands-on progression
- structured but outcome-oriented learning
- portfolio-style implementation mindset

### Reference 5 - Incident Response Training Platforms

Sources:

- https://incidentlabs.io/training/
- https://mirt.app/
- https://maitris.app/platform

What matters for OpsArena:

- progressive information revelation
- decision tracking
- performance analysis
- instructor or reviewer visibility
- analytics for growth, not only pass/fail checks

### Reference 6 - AI SRE / Incident Investigation Products

Sources:

- https://opensre.in/
- https://www.opensre.com/

Inference from these products:

- incident replay and investigation context are valuable product differentiators
- knowledge memory and prior incidents can evolve into future OpsArena features
- recommendations become stronger when grounded in evidence, not only raw answers

## Product Opportunities Derived From Research

- add scenario briefings with partial context and progressive evidence
- add incident timeline events
- add score dimensions beyond correctness:
  - diagnosis quality
  - operational safety
  - time efficiency
  - AWS best-practice alignment
- support role-based play:
  - student
  - reviewer
  - admin
- add team mode or paired resolution mode in a later phase
- add post-incident review summaries
- add difficulty balancing based on user history

## Gaps In Current Project Structure

- templates still use a simple `expected_solution` model
- ticket resolution is still mostly keyword and option driven
- no incident timeline, injected events, or evidence artifacts yet
- no reviewer or mentor workflow yet
- no analytics layer for learning patterns yet
- no scenario authoring standard beyond raw JSON conventions

## Acceptance Criteria

- this benchmark document remains the research source for future roadmap updates
- new major product tasks should reference at least one external benchmark when relevant

## Obsidian Links

- [[PROJECT-TASK-BACKLOG]]
- [[TASK-10-REALISTIC-TICKET-EVALUATION-ENGINE]]
- [[TASK-11-SCORING-STATS-AND-PROGRESSION]]
- [[TASK-15-SECURITY-AND-AUDIT-HARDENING]]
