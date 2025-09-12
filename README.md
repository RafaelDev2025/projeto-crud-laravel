# 📌 Projeto de Registros - Laravel

## 📖 Descrição
Este é um sistema de gerenciamento de pessoas desenvolvido em Laravel 10, projetado com foco em boas práticas de arquitetura e separação de responsabilidades.

O sistema é Multi-Tenant, garantindo que cada usuário tenha acesso apenas aos seus próprios registros.

---

## 🚀 Funcionalidades
- Cadastro seguro de usuários, com proteção de senha.

- Cadastro, e exclusão de pessoas.

- Filtro de pessoas por CPF.

- Interface simples e intuitiva para gerenciamento dos registros.

- Visualização dos registros em uma tabela organizada.

---

## 🏗️ Estrutura do Projeto
### Form Requests
Validações de entrada de dados.

### Controllers
Controle das requisições HTTP e direcionamento das ações.

### Services
Regras de negócio desacopladas do controller.

### Repository
Responsável pelo acesso e manipulação de dados, atuando como intermediário entre o Service e o Model, seguindo boas práticas de abstração.

### Model
Representa as entidades do sistema, conectando o Laravel Eloquent ORM às tabelas do banco de dados.

### Migrate
Arquivos que definem a estrutura do banco de dados, permitindo versionamento e controle das tabelas e colunas.

### Multi-Tenant
- BelongsToTenant: relaciona registros a um tenant específico.

- SetTenant: define o tenant ativo para operações.

- TenantScope: filtra dados automaticamente pelo tenant.

### Views (Blade)
Interface do usuário, construída com Blade, para interação com o sistema.

---

## ⚙️ Tecnologias Utilizadas
- **PHP 8.x**
- **Laravel 10.x**
- **Blade Templates**
- **Composer**

---

## 📂 Instalação e Configuração

### Passo 1: Clonar o repositório
```bash
git clone https://github.com/seu-usuario/projeto-orcamento.git
cd projeto-orcamento
```

### Instalar dependências
```bash
composer install
```

### Configurar o .env
```bash
cp .env.example .env
php artisan key:generate
```

### Configurar banco de dados e rodar migrations
```bash
php artisan migrate
```

## Iniciar o servidor
```bash
php artisan serve
```
---

## 📚 Boas Práticas Demonstradas

### Organização
- Separação de responsabilidades: Controller, Service e Request com funções bem definidas.

- Código organizado e escalável, facilitando futuras implementações.

- Estrutura fácil de manutenção, com rotas, views e lógica bem distribuídas.

- Uso de recursos nativos do Laravel, como validações via Form Request, autenticação, middlewares e Eloquent ORM.

- Multi-Tenancy implementado, garantindo isolamento de dados por usuário.

- Interface limpa e intuitiva, priorizando usabilidade e clareza.

---

## 👨‍💻 Autor
**Rafael Fernando de Oliveira Teixeira**  
Desenvolvedor FullStack  

[LinkedIn](https://www.linkedin.com/in/rafael-teixeira-455621263/) | [GitHub](https://github.com/RafaelDev2025) | [WhatsApp](https://wa.me/5514982280094)
