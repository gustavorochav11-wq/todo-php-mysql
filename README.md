# todo-php-mysql
Aplicação CRUD de lista de tarefas feita com PHP (PDO), MySQL, HTML e CSS.
# Lista de Tarefas (PHP + MySQL)

Aplicação web simples de gerenciamento de tarefas (CRUD) desenvolvida com PHP (PDO), MySQL, HTML5 e CSS3.

## Funcionalidades
- Adicionar novas tarefas com nível de prioridade (`baixa`, `media` ou `alta`)
- Listar tarefas ordenadas das mais recentes para as mais antigas
- Marcar e desmarcar tarefas como concluídas
- Excluir tarefas
- Proteção contra SQL Injection (Prepared Statements via PDO) e XSS (`htmlspecialchars`)

## Estrutura do Projeto
- `index.php` — Página principal com o formulário de cadastro e a listagem das tarefas
- `salvar.php` — Valida e insere uma nova tarefa no banco de dados
- `concluir.php` — Alterna o status de conclusão da tarefa
- `excluir.php` — Remove a tarefa do banco de dados
- `conexao.php` — Configuração da conexão PDO com o MySQL
- `style.css` — Estilização da interface
- `schema.sql` — Script SQL para criação do banco de dados e da tabela

## Como executar localmente
1. Inicie o servidor Apache e o MySQL (ex.: XAMPP, Laragon ou WAMP).
2. Copie a pasta do projeto para o diretório do servidor local (ex.: `htdocs`).
3. Importe ou execute o arquivo `schema.sql` no seu gerenciador de banco (DBeaver, phpMyAdmin ou terminal MySQL) para criar o banco e a tabela `tarefas`.
4. Verifique e ajuste usuário, senha e nome do banco no arquivo `conexao.php`, se necessário.
5. Acesse `http://localhost/nome-da-pasta/index.php` no navegador.

Desenvolvido por Gustavo Marques Rocha.
