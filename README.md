# Pronet - Subúrbio Telecomunicações

Sistema web para gestão de contas de clientes de uma empresa de telecomunicações, desenvolvido com **Laravel 10**, **Bootstrap 5** e **Vite**.

## Funcionalidades

### Gestão de contas (CRUD)
- Cadastro de contas com nome, valor, vencimento e situação
- Listagem paginada (10 registros por página)
- Visualização de detalhes da conta
- Edição de registros
- Exclusão com confirmação (SweetAlert2) e Soft Deletes
- Máscara de valor monetário no formulário

### Pesquisa e filtros
- Filtro por nome (busca parcial)
- Filtro por período (data de início e fim)
- Limpar filtros

### Situação da conta
- Alteração rápida da situação ao clicar no badge
- Situações com nome e cor (badges coloridos do Bootstrap)

### Exportação
- Relatório em PDF (domPDF)
- Exportação em CSV (compatível com Excel, com total)
- Exportação em Word (PHPWord)

### E-mail
- Envio de e-mail das contas com vencimento no dia

### Interface
- Layout responsivo com Bootstrap 5
- Select2 com tema Bootstrap 5
- Alertas de feedback (sucesso/erro)
- Localização pt-BR

## Stack

**Backend**
- PHP 8.1+
- Laravel 10
- MySQL
- barryvdh/laravel-dompdf (PDF)
- phpoffice/phpword (Word)
- lucascudo/laravel-pt-br-localization (pt-BR)

**Frontend**
- Vite 4
- Bootstrap 5
- jQuery
- Select2 + select2-bootstrap-5-theme
- SweetAlert2
- Sass

## Rotas

| Método | Rota | Nome |
|---|---|---|
| GET | /index-conta | conta.index |
| GET | /create-conta | conta.create |
| POST | /store-conta | conta.store |
| GET | /show-conta/{id} | conta.show |
| GET | /edit-conta/{id} | conta.edit |
| PUT | /update-conta/{id} | conta.update |
| DELETE | /destroy-conta/{id} | conta.destroy |
| GET | /change-situation-conta/{id} | conta.change-situation |
| GET | /gerar-pdf-conta | conta.gerar-pdf |
| GET | /gerar-csv-conta | conta.gerar-csv |
| GET | /gerar-word-conta | conta.gerar-word |
| GET | /send-email-pendente-conta | conta.send-email-pendente |

## Modelos e banco de dados

- **Conta** (`contas`): nome, valor, vencimento, situacao_conta_id; usa Soft Deletes; pertence a uma `SituacaoConta`.
- **SituacaoConta** (`situacoes_contas`): nome e cor; possui muitas `Conta` (1:N).



## Requisitos

* PHP 8.2 +
* Composer
* Node.js v24.15.0 ou superior

## Como rodar o projeto baixado
Instalar as dependências do PHP
```
composer install
```

Instalar as dependências do Node.js
```
npm install
```
```
Duplicar o arquivo ".env.example" e renomear para ".env"

Alterar no arquivo .env da base de dadas para o nome da sua base de dados.

Exemplo: DB_DATABASE=firstlaravelapp
```

Gerar a chave
```
php artisan key:generate
```

Executar as migration
```
php artisan migrate
```

Executar as Seed
```
php artisan db:seed
```

Iniciar o projeto
```
php artisan serve
```

Executar as bibliotecas do Node.js
```
npm run dev
```

Acessar o conteudo padrão do Laravel
```
http://127.0.0.1:8000\
```

Traduzir para o português
```
https://github.com/lucascudo/laravel-pt-br-localization
```

Instalar a biblioteca para gerar PDF
```
composer require barryvdh/laravel-dompdf
```

### Dependências de front (npm)

Instalar todas de uma vez:
```
npm install
```

Ou individualmente, se necessário:
```
npm install jquery select2 select2-bootstrap-5-theme sweetalert2 bootstrap @popperjs/core
```

> Não há mais dependência de CDN — tudo é empacotado pelo Vite.

### Geração de arquivos

PDF (domPDF):
```
composer require barryvdh/laravel-dompdf
```

Word (PHPWord):
```
composer require phpoffice/phpword
```
