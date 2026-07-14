# BibliOS

Sistema de gerenciamento de biblioteca escolar, desenvolvido para organizar o cadastro do acervo, dos leitores (alunos/professores) e o controle de empréstimos e devoluções de livros — substituindo o antigo controle manual por fichas de papel.

## Sobre o projeto

O BibliOS foi pensado para o dia a dia de uma biblioteca escolar, oferecendo:

- **Login de acesso** com seleção de função (Aluno, Professor ou Bibliotecário)
- **Cadastro de leitores** — nome, e-mail, celular, CPF e histórico
- **Catálogo digital de livros (acervo)** — título, autor, ISBN, edição, editora, ano de publicação, número de páginas, assunto, categoria, descrição e status (Disponível, Emprestado ou Reservado)
- **Edição e exclusão** de leitores e livros
- **Pesquisa** de leitores e livros por diferentes campos
- **Controle de empréstimos** — listagem com situação de cada empréstimo (Entregue, Em andamento, Atrasado)
- **Devolução de livros (baixa)** — registro de data de devolução e observações sobre o estado do livro

## Tecnologias utilizadas

- **PHP** (procedural, com sessões via `session_start()`) — back-end e regras de negócio
- **MySQL** (via `mysqli` com *prepared statements*) — banco de dados
- **HTML5 e CSS3** — estrutura e estilização das páginas
- Estrutura de **templates** (`header.php` / `footer.php`) reaproveitados em todas as páginas

## Estrutura do projeto

```
biblio/
├── config/
│   └── conexao.php        # Conexão com o banco de dados MySQL
├── templates/
│   ├── header.php          # Cabeçalho e menu de navegação
│   └── footer.php          # Rodapé
├── css/
│   └── style.css           # Estilização geral
├── img/                     # Imagens (capas de livros, ícones, etc.)
├── login.php                # Tela de login
├── home.php                 # Página inicial
├── livro.php                # Cadastro e listagem do acervo
├── livro_editar.php         # Edição de livro
├── livro_excluir.php        # Exclusão de livro
├── leitor.php                # Cadastro e listagem de leitores
├── leitor_editar.php         # Edição de leitor
├── leitor_excluir.php        # Exclusão de leitor
├── emplista.php               # Lista de empréstimos
└── baixa.php                  # Devolução (baixa) de livros
```

## Banco de dados

O sistema utiliza um banco MySQL chamado **`biblioos`**, com (pelo menos) duas tabelas principais:

- **`tb_acervo`** — armazena os livros: `id_livros`, `titulo`, `Autor`, `ISBN`, `edicao`, `editora`, `ano_publicacao`, `num_paginas`, `assunto`, `categoria`, `disponibilidade`, `descricao`
- **`tb_leitores`** — armazena os leitores: `id_leitor`, `Nome`, `Email`, `Celular`, `CPF`, `Historico`

> Caso não tenha o script `.sql` do banco, crie as tabelas acima manualmente no MySQL/phpMyAdmin com esses campos antes de rodar o sistema.

## Como executar o projeto

### Pré-requisitos
- **PHP** 7.4 ou superior
- **MySQL** (ou MariaDB)
- Um servidor local como **XAMPP**, **WAMP** ou o servidor embutido do PHP

### Passo a passo

1. **Clone o repositório**
   ```bash
   git clone <url-do-repositorio>
   ```

2. **Crie o banco de dados**
   - Abra o phpMyAdmin (ou outro cliente MySQL)
   - Crie um banco chamado `biblioos`
   - Crie as tabelas `tb_acervo` e `tb_leitores` conforme os campos listados acima

3. **Configure a conexão**
   - Abra o arquivo `config/conexao.php`
   - Ajuste `host`, `user`, `password` e `bd` de acordo com o seu ambiente (por padrão o projeto usa `localhost:3307`, usuário `root` sem senha)

4. **Coloque o projeto no servidor**
   - Se estiver usando XAMPP/WAMP, copie a pasta do projeto para `htdocs` (ou `www`)
   - Ou, com o PHP instalado, rode o servidor embutido dentro da pasta do projeto:
     ```bash
     php -S localhost:8000
     ```

5. **Acesse no navegador**
   ```
   http://localhost/biblio/login.php
   ```
   ou, se estiver usando o servidor embutido:
   ```
   http://localhost:8000/login.php
   ```

## Contexto do projeto

O sistema foi idealizado para uma escola fictícia (*Aprender Mais*), com o objetivo de facilitar o trabalho da bibliotecária, trazendo mais organização, segurança e agilidade ao controle de empréstimos, devoluções e cadastro do acervo.

---
Desenvolvido como projeto de estudo/prática em PHP e MySQL.
