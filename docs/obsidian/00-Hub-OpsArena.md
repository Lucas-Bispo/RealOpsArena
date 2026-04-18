---
title: OpsArena - Hub de Planejamento
tags: [opsarena, laravel11, planejamento, obsidian]
status: active
---

# OpsArena — Hub de Planejamento

> Documento mestre em padrão Obsidian para organizar o projeto Laravel 11 com foco em estabilidade, performance e código limpo.

## Visão Geral
- Nome atual do projeto: **OpsArena** (pode ser alterado depois).
- Stack base: **Laravel 11 + Breeze (Blade + Livewire) + MySQL 8.0 + Tailwind**.
- Domínio funcional: simulador de central de chamados realista para **SysOps / DevOps / DataOps** na AWS.

## Regras Arquiteturais Obrigatórias
- [[01-Arquitetura-e-Qualidade]]

## Roadmap da Primeira Fase (ordem exata)
1. [[T1-Login-e-Registro]]
2. [[T2-Dashboard-Central-de-Chamados]]
3. [[T3-Geracao-de-Tickets-Aleatorios]]
4. [[T4-Visualizacao-e-Resolucao-de-Ticket]]
5. [[T5-Estrutura-de-Banco-e-Migrations]]
6. [[T6-Seeders-Templates-Realistas]]
7. [[T7-Estilo-e-UX]]

## Dependências entre tarefas
- [[T2-Dashboard-Central-de-Chamados]] depende de [[T1-Login-e-Registro]].
- [[T3-Geracao-de-Tickets-Aleatorios]] depende de [[T5-Estrutura-de-Banco-e-Migrations]] e [[T6-Seeders-Templates-Realistas]].
- [[T4-Visualizacao-e-Resolucao-de-Ticket]] depende de [[T3-Geracao-de-Tickets-Aleatorios]].
- [[T7-Estilo-e-UX]] evolui em paralelo, mas validação final ocorre após [[T1-Login-e-Registro]] a [[T4-Visualizacao-e-Resolucao-de-Ticket]].

## Estrutura sugerida no repositório
- `docs/obsidian/00-Hub-OpsArena.md`
- `docs/obsidian/01-Arquitetura-e-Qualidade.md`
- `docs/obsidian/tasks/*.md`

## Definição de pronto (DoD) global da Fase 1
- Autenticação funcional e protegendo todas as rotas.
- Dashboard com estatísticas e listagem de tickets.
- Geração aleatória inteligente de tickets com probabilidade realista.
- Fluxo de resolução com feedback imediato e pontuação.
- Migrations e seeders cobrindo modelos e volume mínimo solicitado.
- Padrão Repository + Service aplicado sem lógica pesada em controllers.
- Qualidade validada por Pint e PHPStan nível 9.
