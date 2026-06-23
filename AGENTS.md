# Portal ETEC Zona Leste - Instrucoes para Agentes

## Resumo

Projeto academico da disciplina PW3 para construir, em etapas, um portal institucional da ETEC Zona Leste com Laravel.

Nesta etapa existe apenas a fundacao tecnica: Laravel 12, Breeze com Blade, SQLite, Home minima, dashboard autenticado basico, cadastro publico removido, fallback 404, documentacao e testes iniciais.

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

Nao substituir por React, Vue, Inertia, Livewire, Bootstrap, Docker, MySQL, PostgreSQL ou autenticacao externa sem autorizacao explicita.

## Estrutura esperada

- `app/` para codigo PHP da aplicacao.
- `routes/web.php` para rotas web.
- `resources/views/` para views Blade.
- `database/migrations/` para migrations.
- `tests/Feature/` para testes de comportamento HTTP.
- `docs/PROJECT.md` para requisitos e planejamento.
- `docs/RULES.md` para regras de desenvolvimento.

## Referencias obrigatorias

- Leia `docs/PROJECT.md` antes de avancar escopo.
- Leia `docs/RULES.md` antes de alterar codigo.
- Preserve os requisitos academicos do projeto.

## Comandos principais

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan serve
npm run dev
npm run build
php artisan test
vendor\bin\pint
```

## Regras de trabalho

- Executar testes ao concluir cada etapa.
- Informar todos os arquivos alterados.
- Nao habilitar cadastro publico.
- Nao trocar o Laravel Breeze.
- Nao remover protecao CSRF.
- Nao criar dependencias desnecessarias.
- Nao avancar alem do escopo solicitado pelo usuario.
- Nao criar CRUD de alunos, notas ou dashboards finais sem nova instrucao.
- Nao versionar `.env`, `vendor`, `node_modules`, logs, caches, tokens, chaves ou credenciais.
- Nao fazer push, publicar remoto, compactar ou criar ZIP sem autorizacao explicita.
