---
title: T1 - Login e Registro
tags: [fase1, auth, breeze]
status: planned
priority: high
---

# T1 — Login e Registro

## Objetivo
Implementar autenticação completa com Laravel Breeze e redirecionar o usuário autenticado para o dashboard da central.

## Escopo
- Tela de login moderna com email, senha e "Remember me".
- Página de registro com nome, email, senha e confirmação.
- Redirecionamento pós-login para dashboard.

## Critérios de aceitação
- Login, registro, logout e persistência de sessão funcionando.
- Rotas privadas protegidas por `auth`.
- UX consistente em desktop e mobile.

## Entregáveis técnicos
- Instalação/configuração do Breeze (Blade + Livewire).
- Ajustes de rotas e redirecionamento pós-autenticação.
- Layout base autenticado reutilizável.

## Dependências
- [[01-Arquitetura-e-Qualidade]]

## Próxima tarefa
- [[T2-Dashboard-Central-de-Chamados]]
