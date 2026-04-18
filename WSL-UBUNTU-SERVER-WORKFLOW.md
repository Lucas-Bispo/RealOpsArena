# WSL Ubuntu 24.04 e Servidor Ubuntu

Este arquivo é a documentação viva do fluxo operacional do projeto.

## Diretriz principal

- Desenvolvimento local sempre via `WSL Ubuntu 24.04`.
- Instalação e operação em servidor sempre assumindo `Ubuntu`.
- Evitar executar Composer, Artisan, NPM e tarefas de build diretamente no PowerShell quando houver equivalente no WSL.

## Caminho atual do projeto

- Windows: `C:\Users\lukao\OneDrive\Documents\RealOpsArena`
- WSL: `/mnt/c/Users/lukao/OneDrive/Documents/RealOpsArena`
- Aplicação Laravel: `/mnt/c/Users/lukao/OneDrive/Documents/RealOpsArena/OpsArena`

## Comandos padrão

```bash
cd /mnt/c/Users/lukao/OneDrive/Documents/RealOpsArena/OpsArena
composer install
npm install
php artisan migrate --seed
npm run build
php artisan serve --host=0.0.0.0 --port=8000
```

## Regras para o decorrer do projeto

- Novas instruções de setup devem ser registradas aqui.
- Sempre documentar diferenças entre ambiente local e produção.
- Configurações sensíveis de produção devem ter equivalente em `.env.production.example`.
- Quando uma dependência exigir pacote de sistema Linux, registrar o comando `apt` correspondente aqui.

## Estado atual

- WSL2 validado com `PHP 8.3.6`.
- Composer validado no Ubuntu.
- Node atualizado para `v20.20.2` no Ubuntu por causa do Tailwind CSS v4.
- Projeto Laravel 11 criado em `OpsArena/`.
