# OpsArena - Especificação Completa do Projeto (Prompt Mestre para Codex / Claude / Cursor)

**Versão:** 1.0 (18 de abril de 2026)  
**Autor:** Lucas (dono do projeto)  
**Objetivo deste documento:** Este é o **prompt mestre** que deve ser usado em **todas** as interações com qualquer IA de código (Codex, Claude, Cursor, etc.).  
Cole **todo este arquivo** no início de cada nova conversa ou quando pedir uma nova feature. A IA deve sempre consultar este documento antes de gerar qualquer código.

---

## 1. Visão Geral do Projeto

**Nome oficial:** OpsArena  
**Descrição:**  
Plataforma web simuladora de **central de chamados** (helpdesk) realista para treinamento de SysOps, DevOps e DataOps focada em AWS (primeira nuvem).  
Os tickets são gerados **aleatoriamente** pelo sistema, com níveis de dificuldade de **Easy → Expert**, simulando exatamente os problemas que profissionais de tecnologia encontram no dia a dia de produção em nuvem.

**Meta final:**  
Criar um ambiente de treino gamificado, com pontuação, feedback imediato e realidade de produção (IAM, VPC, Lambda, S3, billing, EKS, Glue, etc.).

---

## 2. Princípios de Engenharia de Software (OBRIGATÓRIO respeitar sempre)

- Seguir **SOLID** rigorosamente.
- Arquitetura: **Repository Pattern + Service Layer** (nunca lógica de negócio em Controllers ou Models).
- Fat Models, Skinny Controllers.
- Injeção de dependência via Service Container do Laravel.
- Validações **exclusivamente** em Form Requests.
- Autorização via **Policies + Gates**.
- Código 100% em inglês (exceto textos visíveis ao usuário final → Português Brasileiro).
- **Documentação extrema**:
  - PHPDoc completo em **todas** classes, métodos, propriedades e relacionamentos.
  - Comentários inline explicando decisões de arquitetura e segurança.
  - README.md atualizado em cada entrega.
- Qualidade: Laravel Pint + PHPStan (nível 8 ou superior).

---

## 3. Requisitos de Segurança (Enterprise – obrigatório desde o primeiro commit)

- Mass assignment protection (`$fillable` / `$guarded` em todos os models).
- Rate limiting em login, registro e geração de tickets.
- CSRF, XSS e SQL Injection protegidos nativamente pelo Laravel (nunca desabilitar).
- `APP_DEBUG=false` em produção.
- Cookies: `SESSION_SECURE_COOKIE=true` e `HTTP_ONLY=true`.
- Hash de senhas com `Hash::make()`.
- Preparação futura para MFA e Audit Log.
- Todos os inputs validados rigorosamente.

---

## 4. Stack Tecnológica (não alterar)

- **Laravel 11** (versão mais estável em 2026)
- **PHP 8.3+**
- **Laravel Breeze** (Blade + Livewire 3 + Tailwind CSS v4)
- **Banco de dados:** MySQL 8.0
- **Dark mode** nativo (classe `dark` + preferência salva em localStorage)
- **Tema:** Escuro moderno e profissional (estilo admin panel)
- **Ícones:** Heroicons ou Tabler Icons
- **NÃO usar:** Jetstream, Filament, Inertia, Vue/React (ainda)

---

## 5. Estrutura de Banco de Dados (migrations obrigatórias)

- `users` (extendido do Breeze + campo `role`: student | admin)
- `task_templates`
- `tickets`
- `ticket_responses` (histórico de tentativas)

**Campos principais de `task_templates`:**
- `category` (enum: sysops, devops, dataops)
- `difficulty` (enum: easy, medium, hard, expert)
- `aws_service` (string)
- `title`
- `description` (texto realista em PT-BR)
- `expected_solution` (JSON)
- `tags` (JSON array)

---

## 6. Funcionalidades da PRIMEIRA FASE (implementar nesta ordem exata)

1. Autenticação completa (Login / Registro / Recuperação de senha)
2. Dashboard – Central de Chamados
   - Sidebar moderna
   - Menu: Dashboard | Meus Tickets | Gerar Novo Ticket Aleatório | Templates (admin) | Perfil | Sair
   - Cards de estatísticas
   - Filtros rápidos (categoria e dificuldade)
   - Lista de tickets recentes
   - Botão grande “GERAR NOVO TICKET ALEATÓRIO”
3. Sistema inteligente de geração aleatória de tickets (com seeders de 30+ templates realistas)
4. Visualização e resolução de ticket (múltipla escolha + campo texto livre + feedback imediato com pontuação)

---

## 7. Processo de Desenvolvimento (como a IA deve trabalhar)

**Regra de ouro:**  
Sempre entregue **UM PASSO POR VEZ** e aguarde aprovação do usuário antes de prosseguir.

Ordem obrigatória de entrega:
1. Estrutura inicial do projeto + Breeze + migrations + models + seeders (30 templates) + README.md
2. Autenticação e Dashboard
3. Sistema de Templates + Geração Aleatória de Tickets
4. Página de visualização e resolução de ticket + feedback
5. Sistema de pontuação, estatísticas e histórico

**Em cada entrega:**
- Forneça o código completo dos arquivos alterados/criados.
- Inclua comandos para rodar (migrations, seeds, etc.).
- Atualize o README.md com o que foi feito.
- Mantenha PHPDoc e comentários de segurança.

---

## 8. Seeders Iniciais (obrigatório)

Criar **pelo menos 30 templates realistas** já na primeira entrega:
- 10 SysOps
- 10 DevOps
- 10 DataOps  
Todos com descrições **em português brasileiro** bem realistas (problemas de produção).

---

## 9. Instruções Finais para a IA

- Este documento é a **única fonte de verdade**. Sempre o consulte antes de gerar código.
- Se algo não estiver claro, pergunte ao usuário antes de assumir.
- Código deve ser pronto para produção (estável, seguro e documentado).
- Tema escuro é obrigatório por padrão.
- Todos os textos visíveis ao usuário (títulos, descrições de tickets, mensagens) devem estar em **Português Brasileiro**.

---

**Pronto para começar?**  
Responda apenas:  
**“Entendido. Iniciando Passo 1 completo (estrutura inicial + Breeze + migrations + seeders + README).”**

E aguarde o próximo comando do usuário.

---

**Fim do Prompt Mestre**  
Este arquivo deve ser salvo como `OPS_ARENA_SPEC.md` dentro do projeto e sempre enviado para a IA no início de cada conversa.