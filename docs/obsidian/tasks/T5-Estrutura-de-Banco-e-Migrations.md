---
title: T5 - Estrutura de Banco e Migrations
tags: [fase1, database, migrations]
status: planned
priority: high
---

# T5 — Estrutura de Banco e Migrations

## Objetivo
Modelar a base de dados para suportar autenticação, templates, geração e resolução de tickets.

## Tabelas obrigatórias
- `users` (Breeze + `role` = student/admin)
- `task_templates`
- `tickets`
- `ticket_responses`

## Requisitos de modelagem
- Chaves estrangeiras e índices para consultas comuns.
- Colunas de status e timestamps coerentes.
- Campos JSON quando adequado (`expected_solution`, `tags`, payload de resposta).

## Critérios de aceitação
- Todas as migrations executam em ambiente limpo sem ajustes manuais.
- Relacionamentos Eloquent definidos e documentados.
- Naming em inglês e aderente aos padrões Laravel.

## Dependências
- [[01-Arquitetura-e-Qualidade]]

## Próxima tarefa
- [[T6-Seeders-Templates-Realistas]]
