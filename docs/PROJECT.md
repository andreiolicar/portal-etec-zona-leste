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

Criou repositório Git local, enums `UserRole` e `GradeConcept`, campos `role` e `is_active`, tabelas `courses`, `student_profiles` e `grades`, models, relacionamentos, factories, middlewares `active` e `role`, dashboards provisórios, seeder controlado do professor e testes de segurança/banco.

### Etapa 3 - Gerenciamento de alunos e notas

Implementou:

- `CourseSeeder` com cursos de desenvolvimento;
- cadastro transacional de aluno e perfil acadêmico;
- listagem, pesquisa, visualização e edição de alunos pelo professor;
- redefinição de senha de aluno pelo professor;
- ativação e desativação de conta de aluno;
- cadastro e alteração de notas por bimestre;
- painel do aluno com dados próprios e notas;
- Form Requests para validação dos formulários;
- testes de gerenciamento, autorização e preservação de dados.

As páginas públicas finais de Cursos, Eventos e Formulário ainda não foram implementadas.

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

Visitantes não podem criar contas. O professor é criado por seeder controlado. Alunos são criados apenas por professor autenticado.

## Perfis

Valores de domínio:

- `professor`
- `aluno`

Esses valores são representados por `App\Enums\UserRole`.

### Professor

O professor pode:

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

O aluno pode:

- entrar utilizando conta criada pelo professor;
- visualizar seu próprio perfil;
- visualizar seu RM;
- visualizar seu curso;
- visualizar sua turma;
- visualizar suas notas;
- visualizar o conceito de cada bimestre.

O aluno não pode criar usuários, acessar painel do professor, editar notas, visualizar dados de outro aluno, alterar a URL para acessar registros de terceiros ou usar funções administrativas.

## Modelagem implementada

### Tabela `users`

Campos principais: `id`, `name`, `email`, `password`, `role`, `is_active` e timestamps.

`role` aceita `professor` ou `aluno`. O padrão seguro é `aluno`. `is_active` é booleano com padrão `true`.

### Tabela `courses`

Campos: `id`, `name`, `slug`, `description`, `is_active` e timestamps.

`slug` é único. Cursos não devem ser apagados quando houver alunos associados.

### Tabela `student_profiles`

Campos: `id`, `user_id`, `course_id`, `rm`, `class_name` e timestamps.

Regras: `user_id` é único, `course_id` referencia `courses`, `rm` é único, exclusões usam restrição para preservar histórico e cada usuário aluno pode ter no máximo um perfil acadêmico.

O banco não verifica sozinho se `user_id` pertence a um usuário com role `aluno`; essa regra é garantida pela aplicação.

### Tabela `grades`

Campos: `id`, `student_profile_id`, `professor_id`, `bimester`, `concept`, `observation` e timestamps.

Regras: bimestre entre 1 e 4, conceito entre `I`, `R`, `B` e `MB`, restrição única entre `student_profile_id` e `bimester`, registro do professor responsável e exclusões restritas para preservar histórico.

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

## Dashboards e gerenciamento

- `/dashboard`: redireciona professor para `professor.dashboard` e aluno para `aluno.dashboard`.
- `/professor`: painel do professor com resumo, pesquisa e listagem de alunos.
- `/professor/alunos`: gerenciamento de alunos.
- `/aluno`: painel do aluno com dados próprios e notas.

O professor não exclui alunos definitivamente; a interface usa ativação e desativação para preservar histórico.

## Gerenciamento de alunos e notas

O cadastro de aluno cria `users` e `student_profiles` dentro de transação. A role do aluno não é recebida do formulário e permanece definida pela aplicação como `aluno`.

As notas são salvas por bimestre usando `App\Enums\GradeConcept`. Ao salvar novamente o mesmo bimestre, a aplicação atualiza a nota existente, mantendo a restrição única do banco como proteção adicional.

## Seeders de desenvolvimento

O `CourseSeeder` cria alguns cursos de desenvolvimento para uso local e testes. Essa lista não deve ser tratada como catálogo oficial completo.

O `ProfessorSeeder` usa:

```env
SEED_PROFESSOR_NAME="Professor ETEC"
SEED_PROFESSOR_EMAIL=professor@etec.local
SEED_PROFESSOR_PASSWORD=alterar-senha
```

Comando:

```bash
php artisan migrate:fresh --seed
```

Os seeders são idempotentes.

## Segurança

- Todas as áreas privadas devem utilizar middleware `auth`.
- Rotas administrativas são exclusivas do professor.
- Rotas do aluno mostram apenas dados do usuário autenticado.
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
- Painel do professor.
- Painel do aluno.
- Fallback personalizada.

## Comentários no código

Comentários devem explicar regras de autorização, decisões de segurança, preservação de histórico, regras de notas e comportamentos não óbvios. Não devem repetir instruções evidentes.

## GitHub e entrega

O projeto deverá ser publicado posteriormente no GitHub sem compactar o projeto. Não devem ser enviados arquivos ZIP como forma de entrega.
