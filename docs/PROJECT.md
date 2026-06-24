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

Criou:

- repositório Git local;
- enums `UserRole` e `GradeConcept`;
- campos `role` e `is_active` em `users`;
- tabelas `courses`, `student_profiles` e `grades`;
- models, relacionamentos e factories;
- middlewares `active` e `role`;
- dashboards provisórios de professor e aluno;
- seeder controlado do professor;
- testes de segurança e banco de dados.

O CRUD visual de alunos e notas ainda não foi implementado.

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

Mantido:

- login;
- logout;
- autenticação por sessão;
- proteção CSRF;
- confirmação de senha autenticada.

Removido/desabilitado:

- cadastro público;
- recuperação pública de senha;
- edição do perfil padrão;
- exclusão da própria conta.

Visitantes não podem criar contas. O professor é criado por seeder controlado. Alunos serão criados futuramente apenas por professor autenticado.

## Perfis

Valores de domínio:

- `professor`
- `aluno`

Esses valores são representados por `App\Enums\UserRole`.

### Professor

O professor poderá futuramente:

- acessar painel administrativo;
- cadastrar alunos;
- editar dados dos alunos;
- criar a senha inicial do aluno;
- redefinir a senha do aluno;
- visualizar alunos cadastrados;
- desativar uma conta de aluno;
- atribuir notas bimestrais;
- alterar notas;
- visualizar histórico de notas de cada aluno.

### Aluno

O aluno poderá futuramente:

- entrar utilizando conta criada pelo professor;
- visualizar seu próprio perfil;
- visualizar seu RM;
- visualizar seu curso;
- visualizar sua turma;
- visualizar suas notas;
- visualizar o conceito de cada bimestre.

O aluno não poderá criar usuários, acessar painel do professor, editar notas, visualizar dados de outro aluno, alterar a URL para acessar registros de terceiros ou usar funções administrativas.

## Modelagem implementada

### Tabela `users`

Campos principais:

- `id`
- `name`
- `email`
- `password`
- `role`
- `is_active`
- timestamps

`role` aceita `professor` ou `aluno`. O padrão seguro é `aluno`. `is_active` é booleano com padrão `true`.

### Tabela `courses`

Campos:

- `id`
- `name`
- `slug`
- `description`
- `is_active`
- timestamps

`slug` é único. Cursos não devem ser apagados quando houver alunos associados.

### Tabela `student_profiles`

Campos:

- `id`
- `user_id`
- `course_id`
- `rm`
- `class_name`
- timestamps

Regras:

- `user_id` é único;
- `course_id` referencia `courses`;
- `rm` é único;
- exclusões usam restrição para preservar histórico;
- cada usuário aluno pode ter no máximo um perfil acadêmico.

O banco não verifica sozinho se `user_id` pertence a um usuário com role `aluno`; essa regra deve ser garantida pela aplicação.

### Tabela `grades`

Campos:

- `id`
- `student_profile_id`
- `professor_id`
- `bimester`
- `concept`
- `observation`
- timestamps

Regras:

- bimestre entre 1 e 4;
- conceito entre `I`, `R`, `B` e `MB`;
- restrição única entre `student_profile_id` e `bimester`;
- professor responsável fica registrado;
- exclusões usam restrição para preservar histórico.

## Conceitos de nota

Enum `App\Enums\GradeConcept`:

- `I` - Insuficiente
- `R` - Regular
- `B` - Bom
- `MB` - Muito Bom

Não devem ser usadas notas numéricas nem conversão desnecessária dos conceitos para números.

## Relacionamentos

- `User::studentProfile()`
- `User::gradesGiven()`
- `Course::studentProfiles()`
- `StudentProfile::user()`
- `StudentProfile::course()`
- `StudentProfile::grades()`
- `Grade::studentProfile()`
- `Grade::professor()`

## Middlewares

- `active`: encerra a sessão quando uma conta autenticada está inativa, invalida a sessão, regenera o token CSRF e redireciona para login com mensagem adequada.
- `role:{perfil}`: bloqueia com HTTP 403 quando o usuário não possui a role exigida.

Autorização deve acontecer no backend; esconder botões na interface não é suficiente.

## Dashboards provisórios

- `/dashboard`: redireciona professor para `professor.dashboard` e aluno para `aluno.dashboard`.
- `/professor`: painel provisório do professor.
- `/aluno`: painel provisório do aluno.

Essas telas ainda não são os dashboards finais.

## Seeder do professor

O seeder `ProfessorSeeder` usa:

```env
SEED_PROFESSOR_NAME="Professor ETEC"
SEED_PROFESSOR_EMAIL=professor@etec.local
SEED_PROFESSOR_PASSWORD=alterar-senha
```

Comando:

```bash
php artisan migrate:fresh --seed
```

O seeder é idempotente e usa `updateOrCreate`.

## Segurança planejada

- Todas as áreas privadas devem utilizar middleware `auth`.
- Rotas administrativas devem ser exclusivas do professor.
- Rotas do aluno devem mostrar apenas dados do usuário autenticado.
- Contas desativadas não devem continuar acessando o sistema.
- Senhas devem ser armazenadas apenas por hash.
- Entradas devem ser validadas no backend.
- Formulários mutáveis devem utilizar proteção CSRF.
- IDs enviados pelo navegador não devem ser considerados confiáveis.

## Views futuras

- Home institucional.
- Cursos.
- Eventos.
- Formulário público validado e protegido por CSRF.
- Login.
- Painel final do professor.
- Painel final do aluno.
- Fallback personalizada.

## Comentários no código

Comentários devem explicar regras de autorização, decisões de segurança, preservação de histórico, regras de notas e comportamentos não óbvios. Não devem repetir instruções evidentes.

## GitHub e entrega

O projeto deverá ser publicado posteriormente no GitHub sem compactar o projeto. Não devem ser enviados arquivos ZIP como forma de entrega.
