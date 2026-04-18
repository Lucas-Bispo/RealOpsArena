---
title: T3 - Geração de Tickets Aleatórios
tags: [fase1, random, templates, aws]
status: planned
priority: high
---

# T3 — Geração de Tickets Aleatórios

## Objetivo
Gerar tickets com base em templates realistas, respeitando distribuição de dificuldade próxima da rotina real.

## Escopo
- Sorteio inteligente a partir de `task_templates`.
- Peso de probabilidade com foco em fácil/médio > difícil > expert.
- Persistência do ticket gerado em `tickets` vinculado ao usuário logado.

## Campos de template
- `category` (sysops, devops, dataops)
- `difficulty` (easy, medium, hard, expert)
- `aws_service` (ec2, s3, iam, rds, lambda, vpc, eks, glue, athena, etc.)
- `title`
- `description`
- `expected_solution` (JSON)
- `tags` (array)

## Critérios de aceitação
- Geração não repete excessivamente o mesmo template em sequência.
- Probabilidade pode ser ajustada de forma centralizada (service/config).
- Registro completo do ticket com status inicial coerente.

## Dependências
- [[T5-Estrutura-de-Banco-e-Migrations]]
- [[T6-Seeders-Templates-Realistas]]

## Próxima tarefa
- [[T4-Visualizacao-e-Resolucao-de-Ticket]]
