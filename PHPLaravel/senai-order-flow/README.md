# Testes

### Teste 1:
![alt text](image.png)

### Teste 2:
![alt text](image-1.png)

### Teste 3:
![alt text](image-2.png)

### Teste 4:
```text
> DB::listen(function($query) { dump($query->sql); });                                            

= null

> App\Models\Pedido::with(['cliente', 'produtos'])->get();                                        

"select * from "pedidos"" // vendor\psy\psysh\src\ExecutionLoopClosure.php(55) : eval()'d code:2
"select * from "clientes" where "clientes"."id" in (1, 2)" // vendor\psy\psysh\src\ExecutionLoopClosure.php(55) : eval()'d code:2
"select "produtos".*, "itens_pedido"."pedido_id" as "pivot_pedido_id", "itens_pedido"."produto_id" as "pivot_produto_id", "itens_pedido"."quantidade" as "pivot_quantidade", "itens_pedido"."preco_unitario" as "pivot_preco_unitario", "itens_pedido"."created_at" as "pivot_created_at", "itens_pedido"."updated_at" as "pivot_updated_at" from "produtos" inner join "itens_pedido" on "produtos"."id" = "itens_pedido"."produto_id" where "itens_pedido"."pedido_id" in (1, 2)" // vendor\psy\psysh\src\ExecutionLoopClosure.php(55) : eval()'d code:2
= Illuminate\Database\Eloquent\Collection {#7860
    all: [
      App\Models\Pedido {#7840
        id: 1,
        cliente_id: 1,
        numero_pedido: "PED-2026-001",
        status: "APROVADO",
        data_pedido: "2026-11-10",
        valor_total: 6400,
        created_at: "2026-12-11 18:29:15",
        updated_at: "2026-12-11 18:29:15",
        cliente: App\Models\Cliente {#7982
          id: 1,
          razao_social: "AutoTech Montadora S/A",
          cnpj: "12.345.678/0001-90",
          email: "suprimentos@autotech.com",
          telefone: "(11) 4002-8922",
          created_at: "2026-12-11 18:29:15",
          updated_at: "2026-12-11 18:29:15",
        },
        produtos: Illuminate\Database\Eloquent\Collection {#7862
          all: [
            App\Models\Produto {#7875
              id: 1,
              categoria_id: 1,
              sku: "IND-501",
              nome: "Fresa Metal Duro 12mm",
              preco: 180,
              estoque: 50,
              created_at: "2026-12-11 18:29:15",
              updated_at: "2026-12-11 18:29:15",
              pivot: Illuminate\Database\Eloquent\Relations\Pivot {#7859
                pedido_id: 1,
                produto_id: 1,
                quantidade: 20,
                preco_unitario: 180,
                created_at: "2026-12-11 18:29:15",
                updated_at: "2026-12-11 18:29:15",
              },
            },
            App\Models\Produto {#7878
              id: 3,
              categoria_id: 2,
              sku: "IND-801",
              nome: "Sensor Indutivo PNP M12",
              preco: 320,
              estoque: 80,
              created_at: "2026-12-11 18:29:15",
              updated_at: "2026-12-11 18:29:15",
              pivot: Illuminate\Database\Eloquent\Relations\Pivot {#7861
                pedido_id: 1,
                produto_id: 3,
                quantidade: 10,
                preco_unitario: 280,
                created_at: "2026-12-11 18:29:15",
                updated_at: "2026-12-11 18:29:15",
              },
            },
          ],
        },
      },
      App\Models\Pedido {#8030
        id: 2,
        cliente_id: 2,
        numero_pedido: "PED-2026-002",
        status: "PENDENTE",
        data_pedido: "2026-11-12",
        valor_total: 3600,
        created_at: "2026-12-11 18:29:15",
        updated_at: "2026-12-11 18:29:15",
        cliente: App\Models\Cliente {#7873
          id: 2,
          razao_social: "Metalúrgica Precision Tech",
          cnpj: "98.765.432/0001-10",
          email: "compras@precisiontech.com",
          telefone: "(19) 3881-4500",
          created_at: "2026-12-11 18:29:15",
          updated_at: "2026-12-11 18:29:15",
        },
        produtos: Illuminate\Database\Eloquent\Collection {#7451
          all: [
            App\Models\Produto {#7879
              id: 2,
              categoria_id: 1,
              sku: "IND-502",
              nome: "Broca Canhoneira HSS",
              preco: 240,
              estoque: 30,
              created_at: "2026-12-11 18:29:15",
              updated_at: "2026-12-11 18:29:15",
              pivot: Illuminate\Database\Eloquent\Relations\Pivot {#7876
                pedido_id: 2,
                produto_id: 2,
                quantidade: 15,
                preco_unitario: 240,
                created_at: "2026-12-11 18:29:15",
                updated_at: "2026-12-11 18:29:15",
              },
            },
          ],
        },
      },
    ],
  }
```

### Teste 5:
![alt text](image-3.png)

---

### Teste 6:
![alt text](image-4.png)