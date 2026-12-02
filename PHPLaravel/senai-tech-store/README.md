PASSO 1: Criação do Projeto Usando Composer
composer create-project laravel/laravel senai-tech-store -> feito

PASSO 2: Criação das Migrations de Banco de Dados
Gere os arquivos de migração via Artisan CLI respeitando a ordem cronológica de dependência:
php artisan make:migration create_categorias_table
php artisan make:migration create_fornecedores_table
php artisan make:migration create_produtos_table

1. Arquivo: database/migrations/2026_11_14_100000_create_categorias_table.php
2. Arquivo: database/migrations/2026_11_14_100001_create_fornecedores_table.php
3. Arquivo: database/migrations/2026_11_14_100002_create_produtos_table.php
-> feito


