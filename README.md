# Insight CX — Olhar Inteligente

Sistema de gestão e análise de feedbacks desenvolvido para facilitar a comunicação entre empresas e clientes, utilizando inteligência artificial para interpretar opiniões, identificar problemas e auxiliar na tomada de decisões.

---

## 📌 Sobre o projeto

O **Insight CX** é uma plataforma de Customer Experience (CX) que permite aos clientes registrar elogios e reclamações sobre os serviços de uma empresa.

O sistema conta com um chatbot inteligente responsável por analisar os feedbacks, identificar sentimentos, classificar prioridades e gerar respostas automáticas para situações simples.

Casos que necessitam de intervenção humana são encaminhados para a administração.

## 🚀 Funcionalidades

- Cadastro de empresas e usuários.
- Autenticação e controle de acesso por perfil.
- Envio de feedbacks por clientes.
- Classificação de feedbacks em elogios e reclamações.
- Identificação automática de sentimentos.
- Análise de palavras-chave.
- Classificação de prioridades.
- Respostas automáticas pelo chatbot.
- Encaminhamento de casos importantes para administradores.
- Gerenciamento de sugestões.
- Histórico de feedbacks e respostas.
- Dashboard administrativo com gráficos e indicadores.

## 🛠️ Tecnologias utilizadas

### Frontend
- PHP 8.2+
- HTML5
- CSS3
- JavaScript

### Backend
- PHP 8.2+
- Laravel 12
- Laravel Sanctum
- API REST

### Banco de dados
- MySQL / MariaDB

### Ferramentas
- Composer
- XAMPP
- Visual Studio Code
- Postman

---

# ⚙️ Instalação e configuração

Siga os passos abaixo para executar o projeto em ambiente local.

## 1. Pré-requisitos

Antes de começar, instale as seguintes ferramentas:

| Ferramenta | Finalidade |
|---|---|
| [PHP](https://www.php.net/downloads) | Executar aplicações PHP |
| [Composer](https://getcomposer.org/download/) | Gerenciar dependências PHP |
| [XAMPP](https://www.apachefriends.org/pt_br/index.html) | Servidor local e MySQL |
| [Git](https://git-scm.com/downloads) | Clonar o repositório |
| [VS Code](https://code.visualstudio.com/) | Editor de código |
| [Postman](https://www.postman.com/downloads/) | Testar a API |

Recomenda-se PHP 8.2 ou superior.

## 2. Clonar o repositório

Abra o terminal e execute:

```bash
git clone https://github.com/Dhiogo-Antonio/InsightCX-app.git
```

Entre na pasta:

```bash
cd InsightCX-app
```

## 3. Configurar o frontend

O frontend utiliza PHP para apresentar as páginas e realizar a comunicação com a API Laravel.

Não é necessário instalar frameworks JavaScript.

Inicie o servidor PHP na raiz do projeto:

```bash
php -S localhost:8080
```

Acesse pelo navegador:

```text
http://localhost:8080
```

## 4. Configurar o backend (API Laravel)

**Importante:** o frontend depende da API Laravel para autenticação, cadastro, gerenciamento de feedbacks e demais funcionalidades.

O backend deve ser instalado e executado separadamente.

Entre na pasta do projeto da API Laravel:

```bash
cd caminho/para/insightcx-api
```

Instale as dependências:

```bash
composer install
```

Crie o arquivo de ambiente:

```bash
copy .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

## 5. Configurar o banco de dados

Inicie o MySQL pelo XAMPP.

Acesse o phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Crie um banco de dados com o nome:

```text
insightcx-db
```

Configure o arquivo `.env` da API:

```env
APP_NAME=InsightCX
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=insightcx-db
DB_USERNAME=root
DB_PASSWORD=
```

Ajuste usuário e senha conforme a configuração do seu MySQL.

Execute as migrations:

```bash
php artisan migrate
```

Esse comando criará as tabelas necessárias para o funcionamento da aplicação.

## 6. Executar a API

Na pasta do backend, execute:

```bash
php artisan serve
```

A API ficará disponível em:

```text
http://127.0.0.1:8000
```

As rotas da API estarão disponíveis em:

```text
http://127.0.0.1:8000/api
```

## 7. Configurar a comunicação entre frontend e backend

O frontend precisa apontar para o endereço em que a API está sendo executada.

Utilize como endereço-base:

```text
http://127.0.0.1:8000/api
```

Caso esteja executando em outra porta ou endereço, atualize a configuração correspondente no frontend.

A autenticação utiliza Laravel Sanctum, com token de acesso armazenado na sessão PHP.

## 8. Executar o sistema

Para utilizar o Insight CX, mantenha dois terminais abertos.

**Terminal 1 — Backend Laravel**

```bash
cd caminho/para/insightcx-api
php artisan serve
```

**Terminal 2 — Frontend PHP**

```bash
cd caminho/para/InsightCX-app
php -S localhost:8080
```

Acesse:

```text
http://localhost:8080
```

---

# Estrutura do frontend

```text
InsightCX-app/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── views/
│   ├── admin/
│   └── cliente/
│
├── index.php
├── logout.php
└── README.md
```

**Observação:** a API Laravel possui estrutura e instalação independentes do frontend.

---

# Chatbot inteligente

O Insight CX possui um mecanismo de análise de feedbacks que auxilia na identificação de situações que exigem atenção.

O processamento considera:

- Sentimento identificado.
- Palavras-chave.
- Aspectos positivos e negativos.
- Problemas identificados.
- Prioridade do atendimento.
- Recomendações gerenciais.
- Respostas automáticas.

Feedbacks simples podem receber respostas automáticas, enquanto situações mais críticas são encaminhadas para avaliação administrativa.

# Segurança

- Autenticação por tokens utilizando Laravel Sanctum.
- Controle de acesso por tipo de usuário.
- Proteção de rotas administrativas.
- Gerenciamento de sessões.
- Senhas armazenadas com hash no backend.

**Importante:** não compartilhe arquivos `.env`, senhas ou tokens de autenticação no GitHub.

# Desenvolvedor

**Dhiogo Antonio Marestoni dos Santos**

Projeto desenvolvido com foco em Customer Experience (CX), análise inteligente de feedbacks e melhoria contínua dos serviços empresariais.

---

Se este projeto foi útil, considere deixar uma estrela no repositório!

**Repositório:** https://github.com/Dhiogo-Antonio/InsightCX-app
