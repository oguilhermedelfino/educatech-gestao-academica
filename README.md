<p align="center">
🎓
</p>

<h1 align="center">
EducaTech SENAI
</h1>

<p align="center">
Sistema de Gestão Acadêmica desenvolvido em <strong>PHP</strong>, focado na evolução de arquitetura backend, organização de código e integração com banco de dados.
</p>

<p align="center">
<img src="https://img.shields.io/badge/php-8.x-blue.svg" alt="PHP">
<img src="https://img.shields.io/badge/postgres-database-blue.svg" alt="PostgreSQL">
<img src="https://www.google.com/search?q=https://img.shields.io/badge/architecture-MVC-orange.svg" alt="MVC Structure">
<img src="https://img.shields.io/badge/status-active-success.svg" alt="Status">
</p>

---

## 🎯 Sobre o Projeto

O <strong>EducaTech SENAI</strong> é uma plataforma web para controle de alunos, disciplinas e matrículas.

Este projeto representa uma <strong>revisão aprofundada da matéria de Backend</strong> e uma evolução significativa das habilidades de desenvolvimento. O foco principal foi migrar de um código estrutural simples para uma <strong>arquitetura organizada</strong>, implementando padrões MVC e melhores práticas de separação de responsabilidades.

Diferente de versões anteriores, este sistema abandona o uso de mysqli e MySQL para adotar <strong>PDO (PHP Data Objects)</strong> com <strong>PostgreSQL</strong>, garantindo maior abstração, tratamento de erros robusto e integridade de dados.

---

## 🚀 Tecnologias e Evolução

- <strong>PHP 8+ (Modern Backend)</strong>

Utilizado com tratamento de exceções (Try/Catch) para gerenciar a regra de negócios e fluxo da aplicação.

- <strong>PDO & PostgreSQL</strong>

Migração do banco de dados para PostgreSQL, utilizando PDO para conexões estáveis e Prepared Statements para execução de queries.

- <strong>Arquitetura MVC (Adaptada)</strong>

Separação clara de responsabilidades:

views/: Interface com o usuário.

actions/: Processamento de formulários e lógica (Controllers).

config/: Configurações globais e de banco.

assets/: Recursos estáticos (CSS, Imagens).

- <strong>HTML5 & CSS3 Refinado</strong>

Interface modernizada com variáveis CSS, design responsivo, cards e feedback visual para o usuário.

---

## 📋 Funcionalidades

O sistema oferece um painel administrativo completo:

### 🔒 <strong>Controle de Acesso</strong>

Sistema de Login e Logout gerenciado via sessões PHP (session_start) para proteger as áreas administrativas e garantir que apenas usuários autenticados acessem o sistema.

### 👥 <strong>Gestão de Alunos (CRUD)</strong>

Cadastro, listagem, edição e exclusão de alunos. O sistema valida dependências antes de excluir (proteção de Chave Estrangeira no banco).

### 📚 <strong>Controle de Disciplinas</strong>

Gerenciamento das matérias oferecidas pela instituição.

### 📝 <strong>Matrículas Inteligentes</strong>

Vínculo entre Alunos e Disciplinas (relação N:N). Listagens cruzadas utilizando JOINs no banco de dados para exibir nomes ao invés de IDs.

### 🔍 <strong>Consultas Específicas</strong>

Relatórios que filtram quais disciplinas um aluno está cursando ou quais alunos pertencem a uma determinada turma.

---

## 📂 Estrutura do Projeto

A organização de pastas foi pensada para facilitar a manutenção e escalabilidade:

```json
educatechSENAI/
│
├── actions/           # Lógica de processamento (Insert, Update, Delete, Login)
├── assets/            # Arquivos estáticos (CSS, Imagens)
├── config/            # Conexão com o banco (PDO)
├── database/          # Script SQL
├── includes/          # Componentes reutilizáveis (Header, Footer)
├── views/             # Páginas visuais do sistema
└── README.md          # Documentação
```

---

## 🛠️ Como Executar o Projeto

### 1️⃣ Pré-requisitos

- Servidor Web (Apache/XAMPP ou PHP Built-in Server)

- <strong>PostgreSQL</strong> instalado e rodando

- PHP 8.0 ou superior (com extensão pdo_pgsql habilitada)

### 2️⃣ Configuração do Banco de Dados

Crie um banco de dados no PostgreSQL chamado educatechsenai.

Para que o sistema funcione, você deve executar os scripts SQL na seguinte ordem:

<strong>Criar Estrutura:</strong> Execute o arquivo database/schema.sql para criar as tabelas.

⚠️ <strong>IMPORTANTE:</strong> Como o sistema é protegido por login, <strong> deve-se inserir o primeiro usuário manualmente no banco de dados</strong>. Sem isso, não será possível acessar o painel inicial.

### 3️⃣ Configuração da Conexão

Abra o arquivo config/conexao.php e atualize as credenciais do seu banco

### 4️⃣ Executar a aplicação

Se estiver usando o servidor embutido do PHP, navegue até a pasta raiz do projeto e execute:

```bash
php -S localhost:8000
```

Acesse a aplicação em: <strong>http://localhost:8000</strong>

---

## 👤 Autor

Desenvolvido por <strong>Guilherme Delfino de Souza</strong>