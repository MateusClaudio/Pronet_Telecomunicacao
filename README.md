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

Instalar a biblioteca para as caixas de dialogo SweetAlert2
```
Opcional: npm install sweetalert2

Atual: CDN - 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
```

Instalar a biblioteca para o Select2
```
npm install select2
```
Instalar o jQuery
```
npm install jquery
```

Instalar o tema do Bootstrap 5 para o select2
```
npm install select2-bootstrap-5-theme
```
Instalar a dependência para gerar word
```
composer require phpoffice/phpword
```
