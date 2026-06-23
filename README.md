# Portal ETEC Zona Leste

Projeto academico da disciplina PW3 para construcao gradual de um site institucional da ETEC Zona Leste com Laravel.

## Objetivo

O objetivo final e entregar um portal com paginas publicas, autenticacao, areas autenticadas para professor e aluno, e backend para gerenciamento e consulta de notas bimestrais por conceito.

Nesta etapa, somente a fundacao tecnica foi criada. O sistema completo de alunos, perfis academicos, cursos, eventos, formulario final e notas ainda nao foi implementado.

## Stack

- PHP 8.2 ou superior
- Laravel 12
- Laravel Breeze com Blade
- Blade Templates
- Tailwind CSS 4
- Vite
- SQLite
- Eloquent ORM
- PHPUnit

Nao fazem parte desta stack: React, Vue, Inertia, Livewire, Docker, Sail como ambiente obrigatorio, MySQL, PostgreSQL, Bootstrap ou autenticacao externa.

## Requisitos locais

- PHP 8.2+
- Composer
- Node.js
- npm
- Git
- Extensoes PHP necessarias ao Laravel e SQLite, incluindo `PDO`, `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype` e `fileinfo`.

## Instalacao

```bash
composer install
npm install
```

Crie o arquivo de ambiente local:

```bash
copy .env.example .env
```

No Linux/macOS, use:

```bash
cp .env.example .env
```

Configure no `.env` local:

```env
APP_NAME="Portal ETEC Zona Leste"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=pt_BR
APP_TIMEZONE=America/Sao_Paulo
DB_CONNECTION=sqlite
```

Crie o banco SQLite local se ele ainda nao existir:

```bash
type nul > database\database.sqlite
```

No Linux/macOS, use:

```bash
touch database/database.sqlite
```

Gere a chave da aplicacao:

```bash
php artisan key:generate
```

Execute as migrations padrao:

```bash
php artisan migrate
```

## Execucao

Servidor Laravel:

```bash
php artisan serve
```

Frontend em desenvolvimento:

```bash
npm run dev
```

Build de producao dos assets:

```bash
npm run build
```

Testes:

```bash
php artisan test
```

Formatacao:

```bash
vendor\bin\pint
```

## Perfis planejados

O sistema final tera dois tipos de usuario no dominio e no banco:

- `professor`
- `aluno`

O professor podera futuramente acessar um painel administrativo, cadastrar alunos, editar dados, definir senha inicial, redefinir senha de aluno, desativar conta de aluno e gerenciar notas bimestrais.

O aluno podera futuramente acessar apenas seus proprios dados, RM, curso, turma, notas e conceitos. O aluno nao podera criar usuarios, acessar painel de professor, editar notas ou consultar dados de outro aluno.

## Notas planejadas

As notas serao registradas por bimestre usando conceitos:

- `I` - Insuficiente
- `R` - Regular
- `B` - Bom
- `MB` - Muito Bom

Nao serao usadas notas numericas. Cada aluno podera ter no maximo uma nota por bimestre, regra que devera ser protegida por validacao da aplicacao e restricao unica no banco de dados.

## Estado atual

Implementado nesta etapa:

- Laravel 12 criado em `portal-etec-zona-leste`
- Breeze com Blade instalado
- Login, logout, recuperacao de senha, confirmacao de senha e perfil basico preservados
- Cadastro publico desabilitado
- SQLite configurado
- Locale `pt_BR` e timezone `America/Sao_Paulo`
- Home minima
- Dashboard autenticado padrao do Breeze
- Rota fallback com view 404 simples
- Documentacao inicial em `docs/PROJECT.md`, `docs/RULES.md` e `AGENTS.md`
- Testes minimos da fundacao

## Pendencias

- CRUD de alunos
- Dashboard final do professor
- Dashboard final do aluno
- Lancamento e edicao de notas
- Migrations finais de `student_profiles` e `grades`
- Paginas finais de Cursos, Eventos e Formulario
- Conteudo institucional final
- Autorizacao completa por perfil
- Seeder controlado do professor
- Screenshots das views finais
- Publicacao posterior no GitHub sem compactar o projeto

As screenshots serao adicionadas quando as views finais forem concluidas.
