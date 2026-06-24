# Portal ETEC Zona Leste

Projeto acadêmico da disciplina PW3 para construção gradual de um portal institucional da ETEC Zona Leste com Laravel.

## Objetivo

O objetivo final é entregar um portal com páginas públicas, autenticação, áreas autenticadas para professor e aluno, e backend para gerenciamento e consulta de notas bimestrais por conceito.

A Etapa 3 implementou o gerenciamento autenticado de alunos e notas. As páginas públicas finais de Cursos, Eventos e Formulário continuam pendentes.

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

Execute as migrations com os cursos de desenvolvimento e o professor local:

```bash
php artisan migrate:fresh --seed
```

## Seeders de desenvolvimento

O `CourseSeeder` cria cursos de desenvolvimento para permitir o cadastro local de alunos. Essa lista não representa a lista oficial completa da ETEC.

O `ProfessorSeeder` usa variáveis do `.env`:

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

Fluxos autenticados:

- `/dashboard`: redireciona conforme a role autenticada.
- `/professor`: painel do professor com resumo, pesquisa e listagem de alunos.
- `/professor/alunos`: gerenciamento de alunos.
- `/aluno`: painel do aluno com dados próprios e notas.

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

## Gerenciamento implementado

Professor autenticado pode:

- listar e pesquisar alunos por nome, e-mail ou RM;
- cadastrar aluno com usuário e perfil acadêmico em transação;
- visualizar e editar nome, e-mail, RM, curso e turma;
- redefinir a senha do aluno;
- ativar ou desativar conta de aluno;
- cadastrar e alterar conceitos do 1º ao 4º bimestre.

Aluno autenticado pode:

- visualizar apenas seus dados acadêmicos;
- visualizar situação da conta;
- visualizar notas dos quatro bimestres;
- consultar o significado de cada conceito.

## Notas

As notas são registradas por bimestre usando conceitos:

- `I` - Insuficiente
- `R` - Regular
- `B` - Bom
- `MB` - Muito Bom

Não são usadas notas numéricas. A tabela `grades` possui restrição única para impedir duas notas do mesmo aluno no mesmo bimestre. A tela do professor atualiza a nota existente quando o conceito de um bimestre é alterado.

## Estado atual

Implementado:

- Laravel 12 com Breeze Blade.
- SQLite configurado.
- Git local inicializado.
- Roles `professor` e `aluno`.
- Controle de conta ativa.
- Migrations do domínio acadêmico.
- Models, factories e relacionamentos.
- Seeders idempotentes de cursos e professor.
- Middlewares de autorização.
- Gerenciamento de alunos e notas.
- Dashboard do aluno para consulta dos próprios dados.
- Testes de autenticação, autorização, conta inativa, banco, seeder, alunos e notas.

Ainda pendente:

- Páginas finais de Cursos, Eventos e Formulário.
- Conteúdo institucional final.
- Screenshots das views finais.
- Publicação posterior no GitHub sem compactar o projeto.
