# Portal ETEC Zona Leste

## Contexto

Projeto acadêmico da disciplina PW3 com prazo informado para 27/06/2026.

O objetivo geral é construir um site institucional da ETEC Zona Leste utilizando Laravel, com páginas públicas, autenticação, áreas autenticadas para professor e aluno, e backend para gerenciamento e consulta de notas.

## Tecnologias

- Laravel 12
- PHP 8.2 ou superior
- Composer
- Laravel Breeze com Blade
- Blade Templates
- Tailwind CSS 4
- Vite
- SQLite
- Eloquent ORM
- PHPUnit

Não devem ser utilizados React, Vue, Inertia, Livewire, Docker, Laravel Sail como ambiente obrigatório, MySQL, PostgreSQL, Bootstrap, autenticação externa ou APIs desnecessárias.

## Escopo por etapas

### Etapa 1 - Fundação técnica

Criou a base Laravel 12, Breeze com Blade, SQLite, Home mínima, login, fallback 404, documentação inicial e testes mínimos.

### Etapa 2 - Domínio, autorização e banco

Criou enums, campos `role` e `is_active`, tabelas acadêmicas, models, relacionamentos, factories, middlewares `active` e `role`, dashboards provisórios, professor por seeder e testes de segurança/banco.

### Etapa 3 - Gerenciamento de alunos e notas

Implementou cadastro transacional de aluno e perfil acadêmico, listagem, pesquisa, visualização, edição, redefinição de senha, ativação/desativação, notas bimestrais e painel do aluno.

### Etapa 4 - Páginas públicas e formulário

Implementou:

- layout público reutilizável;
- Home institucional;
- página Cursos com cursos ativos do banco;
- página Eventos com eventos publicados ordenados por data;
- formulário público com validação, CSRF e persistência;
- tabela `events`;
- tabela `contact_messages`;
- consulta protegida de mensagens recebidas pelo professor;
- fallback 404 com o layout público;
- seeders demonstrativos de cursos e eventos;
- testes das páginas públicas, formulário, autorização e regressões.

Os dados de cursos e eventos são demonstrativos do projeto acadêmico e não representam catálogo ou agenda oficial.

## Requisitos obrigatórios do projeto final

- View Home
- View Cursos
- View Eventos
- View Formulário
- Login com Laravel Breeze
- Área autenticada para professor
- Área autenticada para aluno
- Backend para gerenciamento e consulta de notas
- Migrations
- Proteção CSRF
- Rota fallback
- Comentários úteis no algoritmo
- README completo e elaborado
- README com imagens das views finais
- Publicação posterior no GitHub
- Entrega sem compactar o projeto

## Autenticação

O projeto utiliza Laravel Breeze com Blade.

Mantido: login, logout, autenticação por sessão, proteção CSRF e confirmação de senha autenticada.

Removido/desabilitado: cadastro público, recuperação pública de senha, edição do perfil padrão e exclusão da própria conta.

## Perfis

Valores de domínio:

- `professor`
- `aluno`

Esses valores são representados por `App\Enums\UserRole`.

O professor gerencia alunos, senhas, situação da conta, notas e mensagens recebidas. O aluno visualiza somente seus próprios dados acadêmicos e notas.

## Modelagem implementada

### Tabela `users`

Campos principais: `id`, `name`, `email`, `password`, `role`, `is_active` e timestamps.

### Tabela `courses`

Campos: `id`, `name`, `slug`, `description`, `is_active` e timestamps. A página pública mostra apenas cursos ativos.

### Tabela `student_profiles`

Campos: `id`, `user_id`, `course_id`, `rm`, `class_name` e timestamps.

### Tabela `grades`

Campos: `id`, `student_profile_id`, `professor_id`, `bimester`, `concept`, `observation` e timestamps.

### Tabela `events`

Campos: `id`, `title`, `slug`, `description`, `location`, `starts_at`, `ends_at`, `is_published` e timestamps. A página pública mostra apenas eventos publicados.

### Tabela `contact_messages`

Campos: `id`, `name`, `email`, `subject`, `message` e timestamps. As mensagens são criadas pelo formulário público e consultadas apenas por professor autenticado.

## Conceitos de nota

Enum `App\Enums\GradeConcept`:

- `I` - Insuficiente
- `R` - Regular
- `B` - Bom
- `MB` - Muito Bom

Não devem ser usadas notas numéricas nem conversão desnecessária dos conceitos para números.

## Rotas principais

Públicas:

- `/`
- `/cursos`
- `/eventos`
- `/formulario`

Autenticadas:

- `/dashboard`
- `/professor`
- `/professor/alunos`
- `/professor/mensagens`
- `/aluno`

## Segurança

- Todas as áreas privadas usam middleware `auth`.
- Rotas administrativas são exclusivas do professor.
- Rotas do aluno mostram apenas dados do usuário autenticado.
- Contas desativadas não continuam acessando o sistema.
- Senhas são armazenadas apenas por hash.
- Entradas são validadas no backend.
- Formulários mutáveis usam proteção CSRF.
- IDs enviados pelo navegador não devem ser considerados confiáveis.
- Mensagens de contato são renderizadas com escape padrão do Blade.

## Comentários no código

Comentários devem explicar regras de autorização, decisões de segurança, preservação de histórico, regras de notas e comportamentos não óbvios. Não devem repetir instruções evidentes.

## GitHub e entrega

O projeto deverá ser publicado posteriormente no GitHub sem compactar o projeto. Não devem ser enviados arquivos ZIP como forma de entrega.
