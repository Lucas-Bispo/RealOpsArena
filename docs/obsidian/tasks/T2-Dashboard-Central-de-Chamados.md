---
title: T2 - Dashboard Central de Chamados
tags: [fase1, dashboard, tickets]
status: planned
priority: high
---

# T2 — Dashboard Central de Chamados

## Objetivo
Criar a principal tela autenticada com visão operacional de tickets e navegação lateral.

## Escopo
- Sidebar com itens:
  - Dashboard
  - Meus Tickets
  - Novo Ticket Aleatório
  - Templates de Tickets (admin)
  - Meu Perfil
  - Sair
- Cards com métricas:
  - Tickets abertos
  - Resolvidos hoje
  - Taxa de acerto
  - Nível atual
- Filtros rápidos por categoria e dificuldade.
- Lista de tickets recentes com status, dificuldade, categoria e tempo gasto.
- CTA principal: **GERAR NOVO TICKET ALEATÓRIO**.

## Critérios de aceitação
- Dashboard responsivo com dark mode.
- Filtros funcionando sem quebrar paginação/listagem.
- Itens de admin visíveis apenas para role admin.

## Dependências
- [[T1-Login-e-Registro]]
- [[T5-Estrutura-de-Banco-e-Migrations]]

## Próxima tarefa
- [[T3-Geracao-de-Tickets-Aleatorios]]
