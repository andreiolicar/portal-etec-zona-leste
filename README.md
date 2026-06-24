# Portal ETEC Zona Leste

Projeto acadêmico da disciplina PW3 para construção gradual de um portal institucional da ETEC Zona Leste com Laravel.

## Objetivo

O objetivo final é entregar um portal com páginas públicas, autenticação, áreas autenticadas para professor e aluno, e backend para gerenciamento e consulta de notas bimestrais por conceito.

O CRUD visual de alunos e notas ainda não foi implementado. A Etapa 2 criou a fundação do domínio acadêmico, autorização por perfil e banco de dados.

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

Não fazem parte desta stack: React, Vue, Inertia, Livewire, Docker, Sail como ambiente obrigatório, MySQL, PostgreSQL, Bootstrap ou autenticação externa.

## Requisitos locais

- PHP 8.2+
- Composer
- Node.js
- npm
- Git
- Extensões PHP necessárias ao Laravel e SQLite, incluindo `PDO`, `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype` e `fileinfo`.

## Instalação

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
```

No Linux/macOS, use `cp .env.example .env`.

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

Crie o banco SQLite local se ele ainda não existir:

```bash
type nul > database\database.sqlite
```

No Linux/macOS:

```bash
touch database/database.sqlite
```

Execute as migrations com o professor de desenvolvimento:

```bash
php artisan migrate:fresh --seed
```

## Professor de desenvolvimento

O seeder usa variáveis do `.env`:

```env
SEED_PROFESSOR_NAME="Professor ETEC"
SEED_PROFESSOR_EMAIL=professor@etec.local
SEED_PROFESSOR_PASSWORD=alterar-senha
```

Essas credenciais são apenas para ambiente local de desenvolvimento. Não use dados pessoais reais.

## Execução

```bash
php artisan serve
npm run dev
```

Build de produção dos assets:

```bash
npm run build
```

Testes:

```bash
php artisan test
```

Formatação:

```bash
vendor\bin\pint
```

## Domínio implementado

Enums:

- `App\Enums\UserRole`: `professor`, `aluno`
- `App\Enums\GradeConcept`: `I`, `R`, `B`, `MB`

Tabelas:

- `users`: recebeu `role` e `is_active`
- `courses`
- `student_profiles`
- `grades`

Relacionamentos principais:

- `User::studentProfile()`
- `User::gradesGiven()`
- `Course::studentProfiles()`
- `StudentProfile::user()`
- `StudentProfile::course()`
- `StudentProfile::grades()`
- `Grade::studentProfile()`
- `Grade::professor()`

## Autorização

Middlewares:

- `active`: encerra a sessão de usuário inativo e redireciona para login.
- `role:professor`: permite apenas professor.
- `role:aluno`: permite apenas aluno.

Dashboards provisórios:

- `/dashboard`: redireciona conforme a role autenticada.
- `/professor`: painel provisório do professor.
- `/aluno`: painel provisório do aluno.

## Autenticação

Mantido:

- login;
- logout;
- sessão;
- CSRF;
- confirmação de senha autenticada do Breeze.

Removido/desabilitado:

- cadastro público;
- recuperação pública de senha;
- perfil padrão editável;
- exclusão da própria conta.

## Notas planejadas

As notas são registradas por bimestre usando conceitos:

- `I` - Insuficiente
- `R` - Regular
- `B` - Bom
- `MB` - Muito Bom

Não serão usadas notas numéricas. A tabela `grades` possui restrição única para impedir duas notas do mesmo aluno no mesmo bimestre.

## Estado atual

Implementado:

- Laravel 12 com Breeze Blade.
- SQLite configurado.
- Git local inicializado.
- Roles `professor` e `aluno`.
- Controle de conta ativa.
- Migrations do domínio acadêmico.
- Models, factories e relacionamentos.
- Seeder idempotente do professor.
- Middlewares de autorização.
- Dashboards provisórios.
- Testes de autenticação, autorização, conta inativa, banco e seeder.

Ainda pendente:

- CRUD visual de alunos.
- Dashboard final do professor.
- Dashboard final do aluno.
- Lançamento visual de notas.
- Edição visual de notas.
- Páginas finais de Cursos, Eventos e Formulário.
- Conteúdo institucional final.
- Screenshots das views finais.
- Publicação posterior no GitHub sem compactar o projeto.
