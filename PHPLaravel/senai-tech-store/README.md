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



Teste 1:
![alt text](image.png)

Teste 2:
![alt text](image-1.png)

Teste 3:
![alt text](image-2.png)

Teste 4:
![alt text](image-3.png)

Teste 5:
![alt text](image-4.png)
![alt text](image-5.png)

Teste 6:

Teste 7:
![alt text](image-6.png)

Teste 8:
![alt text](image-7.png)