# Sistema de Controle Escolar

Um sistema de gerenciamento escolar desenvolvido em PHP, HTML5, CSS3 e MySQL. O projeto permite realizar o CRUD (Criar, Ler, Atualizar e Deletar) de alunos e professores, além de gerenciar a estrutura do banco de dados escolar.

---

## Tecnologias Utilizadas

- **Linguagem Server-Side:** PHP
- **Banco de Dados:** MySQL
- **Frontend:** HTML5, CSS3
- **Ambiente de Desenvolvimento:** XAMPP / Apache / MySQL Server

---

## Funcionalidades

### Gestão de Alunos
- **Cadastrar:** Formulário de inclusão de alunos no sistema.
- **Consultar:** Busca por ID ou por nome.
- **Alterar:** Edição de dados cadastrais.
- **Excluir:** Remoção de registros do banco de dados.

### Gestão de Professores
- **Cadastrar:** Inclusão de novos professores (`cadastrar_professor.php`).
- **Consultar:** Busca por ID (`consultar_professor_id.php`) ou por nome (`consultar_professor_nome.php`).
- **Alterar:** Atualização de cadastro de docentes (`alterar_professor.php`).
- **Excluir:** Remoção de professores (`excluir_professor.php`).

---

## Estrutura do Projeto

```text
Sistema-de-controle-escolar/
├── assets/                          # Arquivos de estilo (CSS) e imagens
├── banco_controle_escolar.sql       # Script de criação/povoamento do banco de dados
├── conexao.php                      # Conexão com o banco MySQL
├── index.html                       # Página inicial do sistema
├── layout.php                       # Template/estrutura visual compartilhada
├── cadastro.html / cadastrar.php    # Formulário e lógica de cadastro de aluno
├── consultar_*.html / *.php         # Páginas e scripts de consulta (Aluno e Professor)
├── alterar.php / alterar_prof...    # Scripts de atualização de dados
└── excluir.html / excluir_...       # Páginas e scripts de remoção
