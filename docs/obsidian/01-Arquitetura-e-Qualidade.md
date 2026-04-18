---
title: Arquitetura e Qualidade - OpsArena
tags: [arquitetura, qualidade, laravel, clean-code]
status: active
---

# Arquitetura e Qualidade — Regras Base

## Stack e padrões mandatórios
- Laravel 11 (PHP 8.3+).
- Laravel Breeze com **Blade + Livewire** (sem Jetstream e sem Filament nesta fase).
- Banco padrão: MySQL 8.0.
- Form Requests para validação.
- Policies e Gates quando necessário.
- **Repository + Service Layer** estrito.
- Eloquent com relacionamentos claros.
- Nomenclatura 100% em inglês para tabelas, models, migrations e variáveis.
- Comentários de código 100% em inglês.

## Organização técnica sugerida
- `app/Http/Controllers` → controllers leves (somente orquestração HTTP).
- `app/Http/Requests` → validações por caso de uso.
- `app/Repositories` → acesso e consulta de dados.
- `app/Services` → regras de negócio e fluxos complexos.
- `app/Policies` e `app/Providers/AuthServiceProvider.php` → autorização.

## Qualidade automatizada
- Pint como formatter padrão.
- PHPStan level 9 para análise estática.
- Testes (Feature + Unit) para fluxos críticos de ticket.

## Segurança e estabilidade
- Todas as rotas da aplicação sob middleware `auth` (exceto login/registro padrão Breeze).
- Controle de role (`student/admin`) em `users.role` para recursos administrativos.
- Tratamento de erros com mensagens consistentes e fallback seguro.

## Links de execução
- Voltar para [[00-Hub-OpsArena]].
- Próximo item do roadmap: [[T1-Login-e-Registro]].
