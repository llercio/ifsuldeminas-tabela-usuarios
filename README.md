# Tabela de Usuários — IFSULDEMINAS

Sistema web de **tabela de usuários** — cadastro, edição, exclusão, visualização
e login — feito em **PHP puro + MariaDB**, com **Bootstrap 5** e **DataTables**.
Projeto acadêmico do IFSULDEMINAS ("pratiques").

A aplicação segue o padrão **MVC sem framework**: o `index.php` é o
front controller (roteia por `?c=controlador&m=metodo`), os controllers
decidem o que fazer, o DAO fala com o banco e as views só renderizam.

> 🌐 **Versão online no ar:** http://ifsuldeminas-tabela-usuarios.infinityfree.io/
> — hospedada no [InfinityFree](https://infinityfree.com) (PHP + MariaDB).

---

## Como usar

O projeto tem **duas formas de uso**:

### Opção 1 — Usar online (nada para instalar)

1. Acesse **http://ifsuldeminas-tabela-usuarios.infinityfree.io/**
2. Entre com o usuário de demonstração:
   - 👤 Usuário: `professor`
   - 🔑 Senha: `ifsul2026`

Na primeira visita, o InfinityFree exibe uma tela rápida de verificação que
redireciona sozinha para o sistema.

### Opção 2 — Baixar e rodar localmente

1. **Baixe o projeto:**
   - `git clone https://github.com/llercio/ifsuldeminas-tabela-usuarios.git`
   - ou copie a pasta para `htdocs`/`www` do XAMPP/WAMP/Laragon
2. **Importe o banco:** phpMyAdmin → aba **SQL** → importe o `banco.sql`
   (ele cria o banco `pratiques_usuarios` e a tabela `usuario` sozinho)
3. **Ajuste a conexão** em `db/conexao.php`, se o seu MySQL não for
   `localhost` / `root` / sem senha
4. **Acesse** `http://localhost/ifsuldeminas-tabela-usuarios/`

Os usuários de teste estão registrados em `banco.sql` (logins `1`, `2`, `3`...).
As senhas são guardadas com **hash bcrypt** (`password_hash`) — a senha de cada
registro de teste deve ser consultada com o grupo/equipe do projeto.

---

## Funcionalidades

- **Login e logout** com controle de acesso por sessão
- **CRUD completo de usuários**: nome, interesses, login, senha e foto
- **Listagem em tabela** com busca e ordenação (DataTables) e visão em **cards**
- **Página de detalhes** de cada usuário
- **Upload de foto** (JPG, PNG, GIF ou WEBP, até 2 MB) na pasta `uploads/`
- **Banco pronto** em `banco.sql` (banco `pratiques_usuarios`, tabela `usuario`
  com registros de teste)

## Tecnologias

PHP 8 (extensão `mysqli`) · MariaDB/MySQL · Bootstrap 5 · jQuery · DataTables

---

## Estrutura do projeto

| Pasta/arquivo | Papel |
|---|---|
| `index.php` | front controller — roteia `?c=controlador&m=metodo` |
| `controller/` | lógica das ações (`login_controller`, `usuario_controller`) |
| `dao/` | acesso a dados (SQL com prepared statements) |
| `db/` | conexão com o banco (`conexao.php`) |
| `model/` | classe `Usuario` |
| `util/` | controle de acesso por sessão (`controle_acesso.php`) |
| `view/` | telas: login, formulário, lista, cards, detalhes, cabeçalho e rodapé |
| `assets/` | Bootstrap, DataTables, jQuery e CSS próprio (`estilo.css`) |
| `uploads/` | fotos enviadas (protegido por `.htaccess`) |
| `banco.sql` | dump do banco com `CREATE DATABASE` e dados de teste |

---

## Segurança

- **Senha nunca em texto puro:** bcrypt via `password_hash`/`password_verify`
- **SQL com prepared statements** (`prepare` + `bind_param`) — evita injeção
- **Guarda `CONTROLADOR`:** bloqueia o acesso direto aos arquivos internos
- **Controle de acesso por sessão** (`util/controle_acesso.php`) — sem login,
  redireciona para a tela de login
- **`.htaccess` em `uploads/`** impede a execução de arquivos enviados
- **Cabeçalhos anti-cache** (`Cache-Control: no-store`) nas páginas autenticadas
- **Upload validado:** só JPG/PNG/GIF/WEBP de até 2 MB

---

## Observações

- `db/conexao.php` usa credenciais **locais de desenvolvimento**
  (root, sem senha). Em produção, crie um usuário próprio do MySQL.
- A pasta `uploads/` do repositório contém apenas os arquivos de proteção
  (`.htaccess` e `index.html`) — as fotos enviadas ficam apenas na máquina
  onde o sistema roda.
- A versão online (`ifsuldeminas-tabela-usuarios.infinityfree.io`) usa o banco
  `if0_43706497_pratiques` no MySQL do InfinityFree — a conexão de produção
  fica fora deste repositório.
