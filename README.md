# NotePadley

Um espaço para guardar anotações, organizar conhecimentos e manter informações importantes sempre ao alcance.

## Sobre o projeto

O **NotePadley** é uma aplicação web desenvolvida com Laravel, voltada para a criação, organização e gerenciamento de anotações pessoais.

O sistema possui autenticação de usuários, gerenciamento de notas, categorias, etiquetas e anexos, além de uma área administrativa responsável pelo gerenciamento das contas cadastradas.

## Funcionalidades

### Usuários
- Cadastro de usuários.
- Login e autenticação.
- Aprovação de novas contas pelo administrador.
- Edição de informações do perfil.
- Alteração de senha.

### Anotações
- Criar, visualizar, editar e excluir anotações.
- Organizar anotações por categorias.
- Utilizar etiquetas para facilitar a organização.
- Marcar anotações como favoritas.
- Anexar arquivos às anotações.
- Baixar e excluir anexos.

### Administração
- Painel administrativo.
- Visualização da quantidade de usuários.
- Listagem de usuários cadastrados.
- Ativação e desativação de contas.
- Edição de informações dos usuários.
- Exclusão de usuários.

## Tecnologias utilizadas

- PHP
- Laravel 12
- SQLite
- Blade
- Tailwind CSS
- Alpine.js
- Vite
- JavaScript
- HTML5
- CSS3

## Requisitos

Antes de instalar o projeto, certifique-se de possuir:

- PHP 8.2 ou superior.
- Composer.
- Node.js e npm.
- Extensões PHP necessárias para o Laravel, incluindo `pdo_sqlite` e `sqlite3`.
- Git.

## Instalação

As instruções abaixo podem ser utilizadas tanto em ambientes Linux quanto Windows, respeitando os comandos específicos de cada sistema.

### 1. Clonar o repositório

```bash
git clone https://github.com/cayoC-Dev/NotePadly.git
```

Entre na pasta do projeto:

```bash
cd NotePadly
```

### 2. Instalar as dependências PHP

```bash
composer install
```

### 3. Configurar o arquivo de ambiente

Copie o arquivo de exemplo `.env.example` para `.env`.

**Linux:**

```bash
cp .env.example .env
```

**Windows (CMD):**

```cmd
copy .env.example .env
```

### 4. Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 5. Configurar o banco de dados SQLite

No arquivo `.env`, confira se a conexão está configurada para SQLite:

```env
DB_CONNECTION=sqlite
```

Crie o arquivo do banco de dados.

**Linux:**

```bash
touch database/database.sqlite
```

**Windows (CMD):**

```cmd
type nul > database\database.sqlite
```

### 6. Executar as migrations e seeders

```bash
php artisan migrate --seed
```

Esse comando cria as tabelas necessárias e executa os seeders do projeto.

O `DatabaseSeeder` chama automaticamente o `AdminSeeder`, responsável por criar a conta administrativa inicial.

### 7. Instalar as dependências do frontend

```bash
npm install
```

### 8. Compilar os arquivos do frontend

```bash
npm run build
```

### 9. Iniciar a aplicação

```bash
php artisan serve
```

Acesse pelo navegador:

```text
http://localhost:8000
```

## Acesso administrativo

Após executar as migrations e os seeders, a conta administrativa inicial estará disponível:

| Campo | Informação |
|---|---|
| E-mail | admin@admin.com |
| Senha | admin123 |
| Tipo de conta | Administrador |

**Importante:** essas credenciais são destinadas exclusivamente à demonstração e avaliação do projeto. Em ambientes reais, devem ser alteradas.

## Aprovação de novos usuários

O cadastro de novos usuários não libera acesso imediato ao sistema.

O funcionamento é o seguinte:

1. O usuário realiza o cadastro.
2. A conta é criada com status inativo.
3. O administrador acessa o painel administrativo.
4. O administrador ativa a conta.
5. Após a aprovação, o usuário pode realizar o login normalmente.

## Observações

- O banco de dados utilizado é SQLite.
- Os arquivos anexados às notas são armazenados no disco privado da aplicação.
- O arquivo `.env` não é enviado ao repositório por conter configurações locais e informações sensíveis.
- O banco de dados local também não é incluído no repositório.
- A conta administrativa é criada automaticamente pelos seeders.

## Autor

Desenvolvido como projeto acadêmico.

**NotePadley — Suas ideias, organizadas.**


**Alunos.**
1. Cayo da Costa Moura Nº 09
2. Joshua Dantas Santos Nº 24
