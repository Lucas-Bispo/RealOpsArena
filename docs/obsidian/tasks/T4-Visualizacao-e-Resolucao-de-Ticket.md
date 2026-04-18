---
title: T4 - Visualização e Resolução de Ticket
tags: [fase1, resolucao, feedback]
status: planned
priority: high
---

# T4 — Visualização e Resolução de Ticket

## Objetivo
Permitir ao usuário analisar e responder tickets com avaliação imediata.

## Escopo
- Página detalhada do ticket com título, descrição, categoria, dificuldade e tags.
- Resolução por:
  - Múltipla escolha (tickets fáceis).
  - Texto livre (comandos AWS CLI ou passos no console).
- Botão “Enviar Resolução”.
- Feedback imediato: correto/incorreto + explicação + pontuação.

## Critérios de aceitação
- Histórico de tentativas armazenado em `ticket_responses` (quando aplicável).
- Feedback consistente e auditável.
- Atualização de progresso/estatísticas do usuário.

## Dependências
- [[T3-Geracao-de-Tickets-Aleatorios]]

## Próxima tarefa
- [[T7-Estilo-e-UX]]
