# Portal ETEC Zona Leste

## Contexto

Projeto academico da disciplina PW3 com prazo informado para 27/06/2026.

O objetivo geral e construir um site institucional da ETEC Zona Leste utilizando Laravel, com paginas publicas, autenticacao, areas autenticadas para professor e aluno, e backend para gerenciamento e consulta de notas.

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

Nao devem ser utilizados React, Vue, Inertia, Livewire, Docker, Laravel Sail como ambiente obrigatorio, MySQL, PostgreSQL, Bootstrap, autenticacao externa ou APIs desnecessarias.

## Requisitos obrigatorios do projeto final

- View Home
- View Cursos
- View Eventos
- View Formulario
- Login com Laravel Breeze
- Area autenticada para professor
- Area autenticada para aluno
- Backend para gerenciamento e consulta de notas
- Migrations
- Protecao CSRF
- Rota fallback
- Comentarios uteis no algoritmo
- README completo e elaborado
- README com imagens das views finais
- Publicacao posterior no GitHub
- Entrega sem compactar o projeto

## Escopo por etapas

### Etapa 1 - Fundacao tecnica

Esta etapa criou somente a base tecnica do projeto:

- aplicacao Laravel 12;
- Breeze com Blade;
- SQLite;
- configuracao local do nome, locale e timezone;
- login preservado;
- cadastro publico removido;
- Home minima;
- dashboard autenticado basico;
- fallback 404 simples;
- documentacao inicial;
- testes minimos.

Nao foram implementados nesta etapa os modulos finais de alunos, perfis academicos, cursos, eventos, formulario publico final, dashboards finais ou notas.

### Etapas futuras

As proximas etapas deverao implementar a modelagem planejada, autorizacao por perfil, dashboards, CRUD de alunos, lancamento de notas, paginas publicas finais, README com imagens e publicacao posterior no GitHub.

## Autenticacao

O projeto utiliza Laravel Breeze com Blade.

O cadastro publico nao deve existir. Visitantes nao podem criar contas. O professor sera criado futuramente por seeder controlado. Alunos serao criados futuramente apenas por professor autenticado.

O login deve permanecer disponivel. Logout, recuperacao de senha, confirmacao de senha e edicao basica de perfil devem ser preservados conforme a instalacao do Breeze, salvo ajuste futuro justificado.

## Perfis futuros

### Professor

O professor podera futuramente:

- entrar no sistema;
- acessar painel administrativo;
- cadastrar alunos;
- editar dados dos alunos;
- criar a senha inicial do aluno;
- redefinir a senha do aluno;
- visualizar alunos cadastrados;
- desativar uma conta de aluno;
- atribuir notas bimestrais;
- alterar notas;
- visualizar historico de notas de cada aluno.

### Aluno

O aluno podera futuramente:

- entrar utilizando conta criada pelo professor;
- visualizar seu proprio perfil;
- visualizar seu RM;
- visualizar seu curso;
- visualizar sua turma;
- visualizar suas notas;
- visualizar o conceito de cada bimestre.

O aluno nao podera criar usuarios, acessar painel do professor, editar notas, visualizar dados de outro aluno, alterar a URL para acessar registros de terceiros ou usar funcoes administrativas.

## Fluxo planejado de criacao de alunos

1. Professor autenticado acessa o painel administrativo.
2. Professor cadastra os dados do aluno.
3. Sistema cria a conta do aluno e seu perfil academico.
4. Professor define ou redefine senha inicial quando necessario.
5. Aluno acessa somente sua propria area autenticada.

## Regras das notas bimestrais

As notas serao dadas por bimestre e representadas por conceitos:

- `I` - Insuficiente
- `R` - Regular
- `B` - Bom
- `MB` - Muito Bom

Bimestres permitidos:

- 1o bimestre
- 2o bimestre
- 3o bimestre
- 4o bimestre

Cada aluno podera ter no maximo uma nota por bimestre. A implementacao futura devera proteger essa regra na validacao, no banco de dados e por restricao unica entre aluno e bimestre.

Nao devem ser usadas notas numericas nem conversao desnecessaria dos conceitos para numeros.

## Modelagem planejada

### Tabela `users`

Campos futuros:

- `id`
- `name`
- `email`
- `password`
- `role`
- `is_active`
- timestamps

Valores permitidos para `role`: `professor` e `aluno`.

### Tabela `student_profiles`

Campos futuros:

- `id`
- `user_id`
- `rm`
- `course`
- `class_name`
- timestamps

Regras:

- `user_id` relacionado a um usuario aluno;
- cada aluno deve possuir no maximo um perfil;
- RM deve ser unico.

### Tabela `grades`

Campos futuros:

- `id`
- `student_id`
- `professor_id`
- `bimester`
- `concept`
- `observation`, opcional
- timestamps

Regras:

- bimestre entre 1 e 4;
- conceito entre `I`, `R`, `B` e `MB`;
- apenas uma nota por aluno em cada bimestre;
- registro do professor responsavel pelo lancamento.

Essas tres migrations finais ainda nao foram implementadas nesta etapa.

## Seguranca planejada

- todas as areas privadas devem utilizar middleware `auth`;
- rotas administrativas devem ser exclusivas do professor;
- rotas do aluno devem mostrar apenas dados do usuario autenticado;
- esconder botoes nao e suficiente para autorizacao;
- autorizacao deve acontecer no backend;
- o sistema devera utilizar middleware, policies ou regras equivalentes;
- aluno nunca podera acessar dados de outro aluno;
- professor podera operar apenas dentro das funcoes administrativas previstas;
- contas desativadas nao deverao continuar acessando o sistema;
- senhas deverao ser armazenadas apenas por hash;
- todas as entradas deverao ser validadas no backend;
- formularios mutaveis deverao utilizar protecao CSRF;
- IDs enviados pelo navegador nao devem ser considerados confiaveis.

## Views futuras

- Home: pagina institucional inicial da ETEC Zona Leste.
- Cursos: apresentacao dos cursos.
- Eventos: eventos da instituicao.
- Formulario: formulario publico validado e protegido por CSRF.
- Login: autenticacao dos usuarios.
- Painel do professor: gerenciamento de alunos e notas.
- Painel do aluno: consulta dos proprios dados e notas.
- Fallback: pagina personalizada para rotas inexistentes.

## Comentarios no algoritmo

Comentarios devem explicar regras de autorizacao, decisoes de seguranca, regras de notas e comportamentos nao obvios. Nao devem repetir instrucoes evidentes nem aparecer em todas as linhas.

## GitHub e entrega

O projeto devera ser publicado posteriormente no GitHub sem compactar o projeto. Nao devem ser enviados arquivos ZIP como forma de entrega.
