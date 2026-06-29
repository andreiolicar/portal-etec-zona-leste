# Portal ETEC Zona Leste

Projeto acadêmico da disciplina PW3 para construção gradual de um portal institucional da ETEC Zona Leste com Laravel.

## Objetivo

O objetivo final é entregar um portal com páginas públicas, autenticação, áreas autenticadas para professor e aluno, e backend para gerenciamento e consulta de notas bimestrais por conceito.

A Etapa 4 concluiu as páginas públicas obrigatórias, o formulário público com persistência e a área protegida de mensagens para professor.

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

Execute as migrations e seeders:

```bash
php artisan migrate:fresh --seed
```

## Seeders de desenvolvimento

O `CourseSeeder` cria cursos demonstrativos para permitir o cadastro local de alunos e a página pública de cursos. O `EventSeeder` cria eventos demonstrativos publicados e não publicados. Esses dados não representam catálogo ou agenda oficial.

O `ProfessorSeeder` usa variáveis do `.env`:

```env
SEED_PROFESSOR_NAME="Professor ETEC"
SEED_PROFESSOR_EMAIL=professor@etec.local
SEED_PROFESSOR_PASSWORD=alterar-senha
```

Essas credenciais são apenas para ambiente local de desenvolvimento.

## Execução

```bash
php artisan serve
npm run dev
```

Build de produção:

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

- `users`
- `courses`
- `student_profiles`
- `grades`
- `events`
- `contact_messages`

Relacionamentos principais:

- `User::studentProfile()`
- `User::gradesGiven()`
- `Course::studentProfiles()`
- `StudentProfile::user()`
- `StudentProfile::course()`
- `StudentProfile::grades()`
- `Grade::studentProfile()`
- `Grade::professor()`

## Páginas públicas

- `/`: Home institucional.
- `/cursos`: lista cursos ativos do banco.
- `/eventos`: lista apenas eventos publicados, ordenados por data.
- `/formulario`: formulário público de contato/interesse com CSRF, validação e persistência.
- fallback 404: página personalizada sem expor informações internas.

O layout público usa Blade e Tailwind CSS, com identidade visual em vermelho, branco, cinza e tons escuros.

## Área autenticada

Professor:

- gerencia alunos;
- redefine senhas;
- ativa e desativa contas;
- cadastra e altera notas;
- consulta mensagens recebidas pelo formulário público em `/professor/mensagens`.

Aluno:

- consulta apenas seus próprios dados acadêmicos e notas.

## Autenticação e segurança

Mantido:

- login;
- logout;
- sessão;
- CSRF;
- middlewares `auth`, `active` e `role`.

Removido/desabilitado:

- cadastro público;
- recuperação pública de senha;
- perfil padrão editável;
- exclusão da própria conta.

Mensagens recebidas são acessíveis somente por professor. Dados enviados por visitantes são renderizados com escape padrão do Blade.

## Notas

As notas são registradas por bimestre usando conceitos:

- `I` - Insuficiente
- `R` - Regular
- `B` - Bom
- `MB` - Muito Bom

Não são usadas notas numéricas. A tabela `grades` possui restrição única para impedir duas notas do mesmo aluno no mesmo bimestre.

## Capturas de tela

As capturas abaixo foram geradas em ambiente local com dados exclusivamente demonstrativos.

### Páginas públicas

#### Página inicial

Apresentação do portal, acessos principais e conceitos de notas.

![Página inicial](docs/screenshots/home.png)

#### Cursos

Relação dos cursos ativos cadastrados para demonstração.

![Página de cursos](docs/screenshots/cursos.png)

#### Eventos

Agenda demonstrativa com os eventos publicados e ordenados por data.

![Página de eventos](docs/screenshots/eventos.png)

#### Formulário

Formulário público de contato com validação e proteção CSRF.

![Formulário público](docs/screenshots/formulario.png)

### Autenticação

#### Login

Entrada única para professores e alunos, sem cadastro público.

![Página de login](docs/screenshots/login.png)

### Área do professor

#### Painel do professor

Resumo das contas de alunos e acesso às funções administrativas.

![Painel do professor](docs/screenshots/painel-professor.png)

#### Listagem de alunos

Consulta de alunos com pesquisa, situação da conta e ações de gerenciamento.

![Listagem de alunos](docs/screenshots/lista-alunos.png)

#### Cadastro de aluno

Cadastro de usuário e perfil acadêmico com confirmação de senha.

![Cadastro de aluno](docs/screenshots/cadastro-aluno.png)

#### Detalhes do aluno

Visualização dos dados acadêmicos e dos quatro bimestres.

![Detalhes do aluno](docs/screenshots/detalhes-aluno.png)

#### Edição do aluno

Atualização de nome, e-mail, RM, curso e turma.

![Edição do aluno](docs/screenshots/edicao-aluno.png)

#### Redefinição de senha

Fluxo administrativo para redefinir a senha inicial do aluno.

![Redefinição de senha](docs/screenshots/redefinicao-senha.png)

#### Notas bimestrais

Lançamento e visualização dos conceitos `I`, `R`, `B` e `MB`.

![Notas do aluno](docs/screenshots/notas-aluno.png)

#### Mensagens recebidas

Consulta protegida das mensagens enviadas pelo formulário público.

![Mensagens recebidas](docs/screenshots/mensagens.png)

### Área do aluno

#### Painel do aluno

Consulta restrita aos próprios dados acadêmicos e conceitos bimestrais.

![Painel do aluno](docs/screenshots/painel-aluno.png)

### Tratamento de erros

#### Página não encontrada

Fallback personalizado para endereços inexistentes, com resposta HTTP 404.

![Página de erro 404](docs/screenshots/erro-404.png)

## Estado atual

Implementado:

- Fundação Laravel 12 com Breeze Blade.
- SQLite configurado.
- Roles `professor` e `aluno`.
- Controle de conta ativa.
- Gerenciamento de alunos e notas.
- Páginas públicas Home, Cursos, Eventos e Formulário.
- Formulário público com persistência em `contact_messages`.
- Consulta protegida de mensagens para professor.
- Testes de autenticação, autorização, banco, alunos, notas e páginas públicas.
- Views finais revisadas e documentadas com capturas de tela reais.

Ainda pendente:

- Publicação posterior no GitHub sem compactar o projeto.
