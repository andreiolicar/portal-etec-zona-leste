# Portal ETEC Zona Leste - Instruções para Agentes

## Resumo

Projeto acadêmico da disciplina PW3 para construir, em etapas, um portal institucional da ETEC Zona Leste com Laravel.

O projeto possui fundação técnica, domínio acadêmico, autorização por perfil, controle de conta ativa, gerenciamento de alunos/notas e testes de segurança/banco.

## Stack

- PHP 8.2+
- Laravel 12
- Composer
- Laravel Breeze com Blade
- Blade Templates
- Tailwind CSS 4
- Vite
- SQLite
- Eloquent ORM
- PHPUnit

Não substituir por React, Vue, Inertia, Livewire, Bootstrap, Docker, MySQL, PostgreSQL ou autenticação externa sem autorização explícita.

## Estrutura esperada

- `app/Enums/` para enums de domínio.
- `app/Http/Controllers/` para controllers.
- `app/Http/Requests/` para validações de formulários.
- `app/Http/Middleware/` para middlewares.
- `app/Models/` para models.
- `app/Services/` para ações de aplicação quando o controller ficaria extenso.
- `routes/web.php` para rotas web.
- `resources/views/` para views Blade.
- `database/migrations/` para migrations.
- `database/seeders/` para seeders.
- `tests/Feature/` para testes de comportamento HTTP e domínio.
- `docs/PROJECT.md` para requisitos e planejamento.
- `docs/RULES.md` para regras de desenvolvimento.

## Referências obrigatórias

- Leia `docs/PROJECT.md` antes de avançar escopo.
- Leia `docs/RULES.md` antes de alterar código.
- Preserve os requisitos acadêmicos do projeto.

## Comandos principais

```bash
composer install
npm install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
npm run dev
npm run build
php artisan test
vendor\bin\pint
```

## Regras de trabalho

- Executar testes ao concluir cada etapa.
- Informar todos os arquivos alterados.
- Não habilitar cadastro público.
- Não habilitar recuperação pública de senha.
- Não habilitar perfil padrão editável do Breeze.
- Não permitir exclusão da própria conta pelo scaffold padrão.
- Não trocar o Laravel Breeze.
- Não remover proteção CSRF.
- Não criar dependências desnecessárias.
- Não avançar além do escopo solicitado pelo usuário.
- Não implementar páginas públicas finais de Cursos, Eventos ou Formulário sem nova instrução.
- Não permitir exclusão definitiva de alunos pelas telas administrativas.
- Não versionar `.env`, `vendor`, `node_modules`, logs, caches, tokens, chaves, SQLite local ou credenciais.
- Não fazer push, publicar remoto, compactar ou criar ZIP sem autorização explícita.
