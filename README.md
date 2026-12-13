# Curso BackEnd -  1º Semestre - 105h

Prof. Diogo Barbosa

Escola SENAI Americana 

2º Semestre 2026

## Objetivos do Curso

- Desenvolver Aplicações web Server Side, utilizando a linguagem PHP;
- Aplicar Sintaxe nativa Php Vanilla;
- Manipulação HTTP;
- Persistência de Dados(Armazenamento em BD);
- Segurança contra SQL Injection/CSRF;
- Refatoração em POO (Programação Orientada Objeto);
- Arquitetura MVC;
- Utilização do FrameWork Laravel;

## Cronograma do Semestre

Carga Horária: 105h

Duração: 20 Semanas

### Semana 1: Introdução ao BackEnd e Configuração do Ambiente PHP

#### O que é BackEnd

O back-end é a parte de um site ou aplicativo que o usuário não vê, mas que faz tudo funcionar por trás das telas.

- Guarda e organiza informações em um banco de dados;
- Confere se o login e a senha estão corretos;
- Calcula valores, como o frete ou o total de uma compra;
- Garante que os dados de um usuário não apareçam para outro;
- Faz o sistema suportar muitas pessoas usando ao mesmo tempo, sem travar.

As principais linguagens utilizadas no desenvolvimento back-end são PHP, JavaScript/TypeScript, Python, Java, Kotlin, Go (Golang), C# e Rust. 

O backend é o "cérebro" oculto de um site ou aplicativo. Ele roda em um servidor e cuida de tudo o que o usuário não vê na tela.

**As 3 partes básicas de todo backend:**

1. **Servidor:** o "computador" que fica ligado esperando pedidos (requisições);
2. **Banco de dados:**  onde as informações ficam guardadas (usuários, produtos, mensagens, etc.);
3. **Lógica de negócio:**  as regras do sistema (ex: "não deixa comprar se não tiver estoque").

**O Mercado de Trabalho em Back-end**

O desenvolvimento Back-end é uma das áreas mais cruciais da Tecnologia da Informação. 

- Com a transformação digital acelerada, empresas de todos os portes e setores dependem de infraestruturas sólidas e seguras. 

- Setores de Atuação: Bancos, hospitais, e-commerces, logística, indústrias, startups e órgãos públicos utilizam Back-end para suportar suas operações críticas.

- Fatores de Crescimento: O avanço da computação em nuvem, aplicativos móveis, Big Data e IA impulsiona continuamente a busca por profissionais da área.

- Modelos de Trabalho: Alta flexibilidade com vagas presenciais, híbridas e remotas (inclusive com oportunidades internacionais).

#### Ciclo de Vida da Requsição HTTP

##### O que é HTTP

**HTTP**, Hypertext Transfer Protocol, é um protocolo de comunicação utilizado para transferência de informações na WWW(World Wide Web) e em outros sistemas de Redes.

O HTTP é a base para que o cliente e um servidor web troquem informações. Ele permite a requisição e a respostas de recursos, como imagens, arquivos e as própias páginas web, por meio de mensagens padrão (protocolo).

##### Como Funciona o HTTP

1. O cliente estabele contato com o servidor, encamihando uma requisição HTTP;
2. Nessa Requisição o cliente especifica o método pretendido (read-GET, create-POST, update-PUT/PATCH, delete-DELETE)
3. o Servidor processa e responde com uma mensagem HTTP, com os recursos solicitado.

```mermaid

graph TD

    A[Navegador]
    B[HTTP]
    C[Servidor]

    A --> |Request| B
    B --> |Request| C
    C --> |Response| B
    B --> |Response| A

```
---
#### Como funciona na prática o BackEnd
- **Ação do usuário:** Envia uma solicitação pela UI (Interface do Usuário). Exemplo de UI: Tela do celular, Navegador da Internet, Alexa, ...
- **Envio da requisição:** A UI transforma ação do usuário em uma requisição HTTP.
- **O Processamento BackEnd:** o Código BackEnd recebe o pedido, valida os dados e decide o que fazer (Ex: consulta uma informação no banco de dados).
- **Resposta:** o servidor devolve o resultado para UI (Ex: Um login autorizado, uma compra confirmado, uma música, ...).

## Tipos de Requisição HTTP
Os tipos de requisição HTTP indicam uma ação que o usuário deseja executar no servidor. As principais ações são: 

- **GET**: Pede dados de um lugar especifico. "Não Faz Alterações no Servidor"
- **POST:** Envia dados novos para *criar* algo ou processar informações.
- **PUT/PATCH:** Modificar dados ja existentes. *PUT* Atualização Total dos dados. *PATCH* Atualização Parcial dos dados.
- **DELETE:** Apaga um dado do Servidor



---

### Iniciando o PHP

### O que é PHP

**PHP** (Hypertext PreProcessor) é uma liguagem de programação interpretada e open source, focada no desenvolvimento de sistemas para web, pode ser usada junto com HTML para criação de págians web dinâmicas.

### Instalando o PHP

- Fazer o Download do PHP (php.net);
- ZIP - Non Thread Safe 8.5
- Descompactar o arquivo do PHp na pasta C:\src\php (Para descompactar, usar 7zip)
- Modificar o arquivo php.ini-development para => php.ini (criar as configurações do PHP na máquina) - adicionar ou remover funcionalidades do PHP
- Adicionar a pasta do PHP (C:\src\php) as Variaveis de Ambiente do Sitema (PATH) 
- Verificar a instalação rodando o comando php --version

### Contextualizando o PHP

O PHP de fato é uma das linguagens de programação mais populares da atualidade. Ela permite que você crie aplicações web robustas, muito simplificada direto ao ponto. Sem contar que a linguagem traz diversos recursos que facilitam e aceleram o processo de desenvolvimento de sites e sistemas para web. E além do mais, ela ainda tem um ótimo ecossistema, uma excelente comunidade e um grande mercado de trabalho.

### Criando minha primeira aplicação em PHP

Criando um Hello, World!!!

### Criando o perfil de PHPVanilla

-> Profile -> New Profile
-> Extensions:
- PHP IntePhense (A do elefantinho) : Autocomplear (snipets)
- PHP Debug (Xdebug): Acha erros em linha de código
- PHP CS FIXER: Formatação padrão do código (identação)
- PHP Serve: Sobe um serivdor local para acompanhamento em tempo real
---
### Estudo de Constantes e Variáveis em PHP 

Declarar variáveis é alocar um espaço na memória que permite a inclusão e manipulaçã de dados.

**Variáveis**

- devem ser declarados usando "$" antes do nome da variável
- podem ser String, Numérica (Integer e floar), Booleanas e Nulas. Não permite a declaração de Undefined
- são não tipadas (não precisa declarar um tipo na criação), a tipagem é atribuida ao adicionar o valor
- usar o "declare(strict_types=');" na primeira linha do arquivo ; => blindar o sistema contra conflitos de tipos de variáveis.

**Constantes**

- não podem ser modificadas ou redeclaradas após a criação
- pode ser criada usando "const" ou "define"
- não permitem interpolação

---

### Semana 2 - Operadores em PHP (Aritméticos, Relacionais e Lógicos)

#### Estudo de Operadores 

 **Aritméticos**: São usados para realizar cálculos.
 
 | Operador | Nome | Exemplo | Resultado |
 | - | - | - | - |
 | + | Adição| 10 + 5 | 15 |
 | - | Subtração | 10 - 5 | 5 |
 | * | Multiplicação | 10 * 5 | 50 |
 | / | Divisão | 10 / 5 | 2 |
 | % | Módulo (Resto) | 10 % 3 | 1 (10 div 3 da 3, sobra 1) |
 | **| Expoente | 2 ** 3 | 8(2 elevado a 3) |
 
 
 `obs:` O Operador é o melhor  amigo de um programador, permite ordenar listas e organizar fila e pilhas.

 **Relacionais**: São utilizados para comparar e relacionar dois ou mais valores ou informações, o resultado de uma operação relacional é sempre uma booleana (true, false)

 | Operador | Nome | Exemplo | Resultado |
 | - | - | - | - |
 | < | Menor que | 5 < 10 | True |
 | > | Maior que | 5 > 10 | False |
 | <= | Menor ou igual | 10 <= 5 | False
 | >= | Maior ou igual | 18 >= 18 | True |
 | == | Iguais | "10"==10 | False |
 | === | Igualdade Estrita | "10"===10 | False |
 | != | Diferente | "10"!=10 | False |
 | !== | Diferença Estrita |"10"!==10 | True |

 **Lógicos**: Permite a combinação entre sentenças.

 - operador `AND` (E) => && : para o resultado ser verdadeiro, TODAS as Combinações precisam ser verdadeiras
  - true && true => true
  - true && false => false

  - Operador `OR` (OU) => || : para o resultado ser verdadeiro, basta APENAS UMA condição ser verdadeira
  - false || true => true
  - false || false => false

  - Operador `NOT` (Não) => ! : Inverte a lógica da Sentença
  - !true => false
  - !false => true 
  --- 
### Semana 3 - Estrutura de Controle de Dados (Condicionais e Repetição)

- **Conteúdo**: Extruturas `if`, `else`,`elseif`, operadores ternários, `match` => substituto do `switch/case`, loops `for`, `while`, `do-while` e `foreach`

#### Estrutura de Controle de Dados ajudam no precesso de automatização em programa e sistemas

#### Condicionais (IF, ELSE, ELSEIF)

- **Forma de Uso**: 

- Uso do `if` apenas:
Exemplo: aplicar uma desconto do 10% em comprar acima de 100 reais;

```mermaid

graph LR
    A[comando] --> B[condição] --> C[Tomada de Decisão]

```

```php
if ($valorCompra > 100) {
    $valorCompra = $valorCompra * 0.1
}
```

- Uso do `if` seguido do `else`
Exemplo: aplicar um desconto de 10% para compras de acima de 100 reais e 5% para as demais compras

```mermaid

graph LR
    A[Comando] --> B{Condição}
    B --> |true| C[Ação 1]
    B --> |false| D[Ação 2]

```

```php
 if($valorCompra > 100) {
    $valorFinal = $valorCompra*0.1;
 } else{
    $valorFinal = $valorCompra*0.05;
 }

 ```

- Uso do `elseif` (Encadeado)
Exemplo: Compras acima de 200 reais tem 15% de desconto, acima de 100 reais 10% de desconto e qualquer outra compra vai ter 5% de desconto

```mermaid

graph LR
    A[Comando] --> B{Condição}
    B --> |true| C[Ação 1]
    B --> |false| D{Condição 2}
    D --> |true| E[Ação 2]
    D --> |false| F[Ação 3]

```

```php
if($valorCompra > 200){
    $valorFinal = $valorCompra*0.85;
} elseif($valorCompra > 100) {
    $valorFinal - $valorCompra*0.9;
} else {
    $valorFinal = $valorCompra*0.95;
}

```

*Obs*: sempre usar `elseif` para situações que precisam de mais de uma condição, ou seja, fazer encadeamento das condições.

- Uso **ERRADO** do if

Não fazer o encadeamento de condicionais

```php
if($valorCompra > 200) {
    $valorFinal = $valorCompra*o.85;
}
if($valorCompra > 100) {
    $valorFinal = $valorCompra*0,90;
}
if($valorCompra < 100) {
    $valorFinal = $valorCompra*0.95;
}

```

#### Operadores Ternários
Um atalho para a estrutura condicional `if/else`, normalmente escrito em uma única linha de código

` condição ? verdadeira : falso`

Perfeito para decisões curtas de uma linha de comando
Exemplo: Verificar se a pessoa é maior de idade (18)

```php

$idade = 20;
//O formato é : (Condição) ? Verdadeiro : Falso;

$status = ($idade >= 18) ? "Maior de Idade" : "Menor de Idade;
$status2 =($idade<18) ? "Criança" : ($idade<60) ? "Adulto" : "Idoso";

```

#### Expressão Condicional `match` (PHP 8)

No mercado de PHP atual não se usa mais uma de zena de `if/elseif` para checar valores fixos, e o antgo `switch/case` caiu em desuso. Agora usamos o `match`. Ele retorna diretamente o resultado.

```mermaid

graph LR
    A[Valor] --> B{ondicional}
    B --> C[Ação 1]
    B --> D[Ação 2]
    B --> E[Ação 3]
    B --> F[Ação 4]
    B --> G[...]
    B --> H[Ação default]
```

```php
$diaSemana = date("Week"); //Pega o dia da semana em formato numérico

//Transformar dia da semana em formato texto (Domingo,Segunda,...)

$nomeDiaSemana = match($diaSemana){
    "0" => "Domingo",
    "1" => "Segunda",
    "2" => "Terça",
    "3" => "Quarta",
    "4" => "Quinta",
    "5" => "Sexta",
    "6" => "Sábado",
    "defaut" => "Dia Inválido
};

```

---

##### Laços de Repetição

Um laço de repetição faz com que um bloco de códigos rode várias vezes, até que uma condição mande parar.

- o laço `while` (Enquanto)

Ele verifica se a cndição é verdadeira ANTES de entras no laço. Ideal quando você não sabe quantas vezes vai rodar o laço.

```mermaid 

flowchart LR
    A[Início] --> B{Condição}
    B --true--> C[Executa o Laço]
    C --> B
    B --false--> D[Interrompe o Laço]

```

Exemplo (While): Jogo de Adivinhação de um nº Secreto   

```php

$numeroSecreto = 7;

$tentativas = 0;

while($tentativa != $numeroSecreto){
    echo "Tente Novamente"
    //vou pegar um nº aleatório entre 1 e 10
    $tentativa = rand(1,10); 
}

echo "Acertou! o nº secreto é $numeroSecreto";

```

- O laço `do-while` (Faça Enquanto)

A diferença é que ele executa o bloco pelo menos uma vez, mesmo que a condição seja falsa desde o início, pois ele só pergunta no final

```mermaid

flowchart LR

A([Início]) --> B[Execuar Ação]
B --> C[Condição]
C --true--> B
C --false-->D([Fim])

```

Exemplo: Jogo de Adivinhação

```php
$numeroSecreto = rand(1,10)

do {
    $tentativa = rand(1,10); //Simular um palpite aleatório

    if($tentativa == $numeroSecreto){
        echo"Parabéns, Acertou!";
    }
} while ($tentativa != $numeroSecreto);

```

obs: uso ideal do `do-while`, menus de sistema ou solicitações de dados, sistemas interativos; 

---

#### O Freio de Emergência: `break` e `continue`

Às vezes precisamos interferir no laço enquanto ele está rodando

- `break`=> **Para Tudo"** Quebra o laço inteiro e vai embora
- `continue`=> **Pula a rodada** Ele ignora código daquela rodada especifica e pula logo par a próxima repetição.

Exemplo de Aplicação do Código: Sistema de Controle do Elevador

```php 

for($andar = 1 ; $andar<=10; $andar++){
    if($andar ==4){
        echo "Andar $andar está em obras. Passando direto!";
        continue;
    }

    echo "Elevador parou no andar $andar"
}

```
---

##### Laço de Repetição `for`

Use o `for`quando você sabe qunatas vezes precisa repetir uma ação ou quando precisa controlar um contador. Ele possui 3 partes:

- inicialização;
- condição;
- incremento;

Sintaxe:

for(inicialização; condição; incremento;){
    Ação
}

```mermaid 
flowchart LR
A[Início: i=0] --> B{i<10?}
B --true--> C[aAção]
C --> D[i++]
B --false--> E[FIM]
```

Exemplode aplicação: Exibir todos os meses do ano

```php
for($mes=1;$mes<=12;$mes++){
    echo "Mês $mes";
}
```
Nesse exemplo, `$mes` o laço continua enquanto o `$mes` for menor ou igual a 12 e, ao final de cada repetição, `$mes` aumenta o contador em 1

#### Laço de Repetição `foreach`

Use o `foreach` quando precisar percorrer cada item de um **array**. Ele acessa os elemntos diretamente sem que você precise controlar diretamente o contador.

Exemplo: Imprimir todos os itens de um vetor.

```php
$frutas = ["Maça","Banana","Uva","Laranja"];

foreach($frutas as $fruta){
    echo "Fruta:" $fruta;
}
```

Outro Exemplo: Acessar a chave e o valor de cada intem:

```php
$preços = [
    "Caderno" => 25.00,
    "Caneta" => 5.50,
    "Mochila" => 99.00
]; // Vetor não ordenado do tipo chave(Key) => Valor(value) ===> Coleção/Dicionário

//Percorrer o vetor usando o laço foreach
foreach($preços as $produto=>$preço){
    echo "$produto; R$" . number_format($preço,2);
}
// Acessa a chave e o valor de cada item do vetor

```

---
---

#### Desafio : Simuladr de cobrança (FINANSENAI)

#### Desafio Final

---
---

### Semana 4 - Modularização com Funções

#### Principio do DRY (Don't Repeat Yourself)

Se uma lógica foi escrita duas ou mais vezes dentro de um código, essa lógica deve virar uma função.

#### Funções Nativas do PHP

O PHP tem milhares de funções prontas, essa função já criada é chamada de função nativa.

- **O que é uma função?**

Uma função é como uma máquina: você coloca a matéria-prima (Parâmetro), ela processa e devolve um produto final (Retorno)

Exemplo de Função Nativa

```php
$texto = "senai americana";

// usar uma função nativapara substituição de parte do texto ==> str_replace
$textoNovo = str_replace("americana", "são paulo", $texto);
// "senai são paulo"

// usar uma função nativa para substituição das letras minúsculas por letras maiúsculas => strtoupper
echo strtoupper($textonovo); // SENAI SÃO PAULO
```

#### Principais Funções Nativas (Mais Utilizadas)

As funções abaixo já fazem parte do PHP e podem ser chamadas diretamente no código. Observe os parâmetros que cada uma recebe e o tipo de informação que ela retorna.

| Função | Categoria | O que faz | Como usar |
|---|---|---|---|
| `strlen()` | Strings | Retorna a quantidade de caracteres de um texto. | `$tamanho = strlen($texto);` |
| `strtoupper()` | Strings | Converte o texto para letras maiúsculas. | `$resultado = strtoupper($texto);` |
| `strtolower()` | Strings | Converte o texto para letras minúsculas. | `$resultado = strtolower($texto);` |
| `ucfirst()` | Strings | Converte a primeira letra do texto para maiúscula. | `$resultado = ucfirst($texto);` |
| `trim()` | Strings | Remove espaços e quebras de linha no início e no fim do texto. | `$limpo = trim($texto);` |
| `str_replace()` | Strings | Substitui uma parte do texto por outra. | `$novo = str_replace("-", "", $cpf);` |
| `substr()` | Strings | Extrai uma parte do texto a partir de uma posição. | `$inicio = substr($texto, 0, 3);` |
| `explode()` | Strings | Divide um texto e cria um array usando um separador. | `$palavras = explode(" ", $nome);` |
| `implode()` | Arrays | Junta os itens de um array em um único texto. | `$lista = implode(", ", $nomes);` |
| `count()` | Arrays | Conta a quantidade de itens de um array. | `$total = count($produtos);` |
| `in_array()` | Arrays | Verifica se um valor existe dentro de um array. | `$existe = in_array("SP", $estados, true);` |
| `array_push()` | Arrays | Adiciona um ou mais itens ao final de um array. | `array_push($nomes, "Ana");` |
| `array_pop()` | Arrays | Remove e retorna o último item de um array. | `$ultimo = array_pop($nomes);` |
| `sort()` | Arrays | Ordena um array em ordem crescente e reorganiza suas chaves. | `sort($notas);` |
| `array_keys()` | Arrays | Retorna um array contendo as chaves de outro array. | `$chaves = array_keys($produtos);` |
| `number_format()` | Números | Formata um número com casas decimais e separadores definidos. | `$preco = number_format($valor, 2, ',', '.');` |
| `round()` | Números | Arredonda um número para a quantidade de casas informada. | `$media = round($nota, 2);` |
| `max()` | Números | Retorna o maior valor de uma lista ou array. | `$maior = max($notas);` |
| `min()` | Números | Retorna o menor valor de uma lista ou array. | `$menor = min($notas);` |
| `is_numeric()` | Validação | Verifica se o valor é um número ou uma string numérica. | `if (is_numeric($entrada)) { ... }` |
| `isset()` | Validação | Verifica se uma variável existe e não possui valor `null`. | `if (isset($usuario)) { ... }` |
| `empty()` | Validação | Verifica se uma variável está vazia. | `if (empty($pedido)) { ... }` |
| `date()` | Data e hora | Formata uma data ou hora conforme uma máscara. | `$hoje = date('d/m/Y');` |
| `file_exists()` | Arquivos | Verifica se um arquivo ou diretório existe. | `if (file_exists('dados.txt')) { ... }` |
| `file_get_contents()` | Arquivos | Lê todo o conteúdo de um arquivo ou endereço. | `$conteudo = file_get_contents('dados.txt');` |
| `file_put_contents()` | Arquivos | Grava conteúdo em um arquivo, criando-o se necessário. | `file_put_contents('log.txt', $mensagem);` |

**Atenção:** algumas funções modificam o array original, como `sort()`, `array_push()` e `array_pop()`. Já outras retornam um novo valor, como `count()`, `explode()` e `str_replace()`. Em caso de dúvida, consulte a documentação oficial do PHP e verifique o retorno da função.

#### Documentação do PHP

[Acesse a documentação oficial do PHP em português](https://www.php.net/manual/pt_BR/)

Conculte também a [referência de funções do PHP em] (https://www.php.net/manual/pt_BR/funcref.php) para pesquisar a sintaxe, os parâmetros e os valores para cada função

#### Funções Customizadas (Criando suas próprias máquinas)

Quando o PHP não tem a função que queremos, nós a criamos!

**A Regra de Ouro**: Uma função deve focar em `return` (retornar um valor), e não imprimir (`echo`)

Veja a Diferença nesse exemplo:

```php
function calcularTotal($preco, quantidade){
    // a função calcula e retorna o resultado, mas não imprimi nada
    return $preco * quantidade;
}

$total = calcularTotal(25.00, 3);

// imprimir é feito fora da função
echo "Total da compra: R$ " .round($total,2);
//Total da compra: R$ 75.00
```

A função `calcularTotal()` pode ser reutilizada em uma página, relatório ou teste. O `echo` aparece somente fora da função, no momento de apresentar o resultado para o usuário.

##### Padrão de uso corporativo (PHP 8 Strict Types)

No mercado de trabalho, exigimos que a função avise exatamente o **TIPO** de dado que ela espera receber e o **TIPO** de dado que ela vai devolver.

Isso é chamado de **tipagem de funções**. Ao declarar os tipos, o códigos fica mais fácil de entender e o PHP consegue identificar alguns erros antes que eles causem problemas maiores no sistema.

Os tipos mais usados:

* `int`: número inteiro, `10` ou `1024`;
* `float`: número decimal ou ponto flutuante, `10.90`;
* `string`: texto, como: `"Maria"`;
* `bool`: valor lógico, `true` ou `false`;
* `void`: identifica que a função não devolve nenhum valor;


O tipo deve ser escrito antes do nome de cada parâmetro e o tipo da função deve ser escrito após os parênteses, precedido do ":", informando o que a finção vai devolver

Exemplo de uso de função e parâmentros tipados:

```php
function apresentarProduto(string $nome, float $preço): string{
    return "$nome custa R$ $preco";
}

$mensagem = apresentarProduto("Caderno",25.00);
echo $mensagem;
// Caderno custa R$ 25.90
```

> **Resumo**: os tipos dos parâmetros documentam as entradas da função, o tipo após `:` documenta a saida da função.

##### O Tipo Mágico: `VOID`

se uma função faz um trabalho interno e **não retorna NADA**, dizemos que o retorno dela é "vazio" (`void`).

Exemplo de função sem retorno:

```php
function registraLog(string $mensagem): void{
    //apenas salvar em um arquivo de texto, não devolver nenhuma variável
    file_put_contents("erro.log", $mensagem);
}
```

#### escopo e referência (O Segredo da Memória)

##### O que é Escopo? (A Regra de Las Vegas)

*O que acontece dentro da função, fica dentro da função*. Uma variável criada fora não existe la dentro, e uma criada lá dentro morre quando a função acaba.

**Escopo** é o local do programa onde a variável pode ser armazenada/acessada. em PHP, uma variável criada fora de uma função pertence ao *escopo global*, uma variável criada dentro de uma função pertence ao *escopo local*.

Exemplo de Escopo de variável:

```php
$nomeSistema = "CRM SENAI"; //variável global

function criarMensagem(string $nome): string{
    $mensagem = "Bem-Vindo!!!";
    return $mensagem . $nome;
}

echo $nomeSistema; // Correto: está no escopo global
// echo $mensagem //Errado: $mensagem só existe dentro da função, não é acessada fora
echo criarMensagem("Nome do Fulano"); // Correto: A função devolve sua variável local
// CSM SENAI
// Bem-Vindo! Nome do Fulano
```

* *Como Enviar Dados Para Uma Função?*

A forma mais segura e organizada é enviar os dados por **Parâmetros. Assim, a função não precisa acessar diretamente variáveis globais:

```php

function saudar(string $nome):string{
    return "Olá, $nome!";
}

$nomeCliente = "João";
echo saudar($nomeCliente); // Olá João!
```

Nesse Caso, `$nomeCliente` continua no escopo global, mas seu valor é enviado para o parâmentro local `$nome`. A função recebe uma informação, processa e retorna o resultado.

**Exemplo Incorreto**

```php
$nome = "João"; //variável global

function saudar() :string{
    return "Olá, $nome": // Errado: a função não reconhece a variável global
}
```

A função `saudar()`não conhece a variável global `$nome`. Ocasionando um erro no sistema.

> **Resumo**: variáveis protegem os dados internos da função; parâmetros são o caminho recomendado para ecitar Erros e enviar Informações, e `return` é usado para devolver um resultado ao código que chamou a função.

---

### Semana 5 - Arrays e Manipulação Avançada de Dados

Um array (também conhecido como vetor) é uma estrutura de dados usada para armazenar vários valores em uma única variável.

**Tipos de Arrays em PHP**
- Indexados/Ordenados (Numéricos): Usam números inteiros como índices (chaves), que começam em zero por padrão;
- Associativos/Não Ordenados (Strings): Usam chaves(String) para identificar valores;
- Multidimensionais: Contêm um u mais arrays dentro de outros arrays.

**Exemplos de Arrays**

```php
//array indexado
$frutas = ["maça", "banana", "laranja"];

//array associativo
$capitais = [
    "SP" => "São Paulo",
    "MG" => "Belo Horizonte",
    "RJ" => "Rio de Janeiro",
    "ES" => "Vitória"
];

//acessando dados
echo $fruta[0]; //"maça"
echo $capitais["SP"]; //São Paulo

```

> Obs: Em arrays associativos, nós trocamos o os nº do índice por Nomes(Chaves/Keys). A setinha => significa "recebe"

**Arrays Multidimensionais (Banco de Dados na Memória)

É aqui que o "BackEnd" começa de verdade. O Array Multidimensional é o formato como os Bancos de Dados  chegam como resposta as solicitações feitas pelas API.

**Exemplo de Aplicação de Array Multidimensional:**

```php

$clientes = [
    ["id" => 1, "nome"=>"Ana", "email"=>"ana@email.com", "ativo" => true],
    ["id" => 1, "nome"=>"Bruno", "email"=>"bruno@email.com", "ativo" => false],
    ["id" => 1, "nome"=>"Carlos", "email"=>"carlos@email.com"],
];

//Como Acessar o email do Bruno
echo $clientes[1]["email"]; //bruno@gmail.com

```

#### O Melhor Amigo dos Arrays; `O foreach`

O laço de repetição especial para arrays. O `foreach` percorre cada elemento de um array.

**Exemplo de Aplicação:**

```php
foreach($cliente as $clienteAtual){
    echo $clienteAtual["nome"];
    echo $clienteAtual["email"]; 
}
// vai imprimir nome e email de todos os Clientes do Array

```

#### Transformações de Arrays (Arrow Function)

São usadas em Filtragem e Mapeamento de dados de um Array 

- `array_filter`
Serve para buscar dados e devolve apenas os dados que passaram pelo filtro.

```php
$clientesAtivos = array_filter($clientes, fn($c) => &c["ativo"]===true)

// novo array tera apenas os clientes que "ativo" for igual a true
```

- `array_map`
Serve para alterar todos os dados de uma lista de uma única vez

```php
$produtos = [
    ["id"=>1, "preco"=10.00, "setor"=>"jardim"],
    ["id"=>2, "preco"=15.90, "setor"=>"ferramentas"],
    ["id"=>3, "preco"=20.00, "setor"=>"jardim"],
]

// ajuste de preco em 10%
$prodtosAjustados = array_map(fn($p)=>$p[preco] = $p[preco]*1.1, $produtos);
```

#### Debugando um Array (Kit Primeiros Socorros)

-`print_r`
função usada para exibir informações sobre uma variável de forma legível em linguagem natural

```php
print_r($frutas);

//Array
(
    [0] => "maça",
    [1] => "banana",
    [2] => "laranja"
)
```

-`var_dump`
exibi com mais detalhes as informações de um array ou variável em PHP

```php
echo var_dump($frutas);
//Mostra tudo: tipo de dados, tamanho e o valor
```

---

### Semana 6 - Processamento HTTP e Formulários Web

#### Anatomia de um Formulário HTTP para BackEnd

Antes do PHP processar qualquer informação, precisamos coletar informações no FrontEnd através de um `<form>` 

** Exemplo de `<form>` HTML

```html
<form action="processa.php" method="POST">
    <label>Nome Completo</label>
    <input type="text" id="campoNome" name="nomeUsuario" placeholder="Digite seu nome">
    <button type="submit">Cadastrar</button>
</form>
```

**Os 3 Pilares do Formulário**
1. action="processa.php" -> O Destino: Define qual script PHP no servidor receberá os dados.
2. method="POST" -> O Transporte: Define a via de protocolo HTTP usada (GET ou POST)
3. name"nomeUsusario" -> A Etiqueta do Dado: É o nome da chave que o PHP usará no array associativo ($POST ["nomeUsuario]).

> obs: Nunca Confundir `id` com `name`no input, o PHP ignora o `id`

#### O Protocolo HTTP 

Quando o Usuário clica no botão `type="submit"`, o navegador compila todas as informações dos campos preenchidos e dispra um pacote de comunicação padronizado pelo **Protocolo HTTP (Hypertext Transfer Protocol)**

**O Formato de Tranferência**

- **Método GET**: solicitar informações públicas e realizar buscas, mas altamente arriscada para dados privados

- **Método POST**: As informações viajam guardadas dentro do protocolo

#### Testar o uso dos protocolos HTTP 

OK

#### GET vs. POST

1. O Método GET (Cosultas e Filtros)

O método `GET` é utilizados quando a intenção do cliente é **buscar ou filtrar dados** sem alterar o estado do servidor. Os dados enviados via `GET` são anexados diretamente ao final de UEL na forma de uma **Query String**

2. O Método POST (Envio de Cargas Úteis e Mutações)

O método `POST` é utilizado quando o formulário envia dados que devem ser processados para **criar ou modificar registros** no sistema (ex: cadastros de usuários, finalizações de compras, upload de arquivos).

#### Como os Métodos funcionan no PHP (`$_GET`, `$_POST`, `$_SERVER`)

As Variáveis Super Globais são arrays internos pre-definidos que estão sempre acessíveis em qualquer parte do script php, sem precisar serem declaradas.

- **$_GET**: Armazena dados passados pela URL via parâmetros de consulta (query string).
- **$_POST**: Recolhe dados enviados por formulários usando o método HTTP POST.
- **$_SERVER**: Contém informações sobre o servidor, ambiente e caminhos de script.

**Porque usamos `??` para obter dados da SuperGlobal?** 

Usamos o Operador de Nulidade (Coalescência Nula) para verificar o valor da variável não é `null`, se caso for `null`atribuimos um valor para evitar erros no script.

**Exemplo de uso**:

Na primeira vez que uma página é aberta, o formulário ainda não foi enviado. Portanto a chave pode não existir no array.

```php
$nome = $_POST["nome"];
// se escrever desta forma o código pode gerar um aviso de erro.

// a forma correta de escrita é:
$nome = $_POST["nome"] ?? "";
// se $_POST["nome"] não existir, use uma string vazia.

// outra forma de verificar nulidade é usando if/else
if(isset($_POST["nome"])){
    $nome = $_POST["nome"];
}else{
    $nome = "";
}
```

#### Validação de Dados no BackEnd é obrigatória

Muitos desenvolvedores iniciante acreditam que colocar atributos como `required`, `type=email` ou `min=0` na <tag> do HTML é suficiente para proteger o sistema, **isso é ilusão**, sempre devemos fazer validações de dados no código BackEnd. As validações no BackEnd devem acontecer sempre antes do processamento de qualquer dado recebido  pelo usuário.

##### Funções Nativas Essenciais para Limpeza e Validação de Dados.

Abaixo está uma tabela resumida das funções nativas do PHP usadas com frequência para limpar, verificar e validar entradas de formulário.

| Função | Descrição | Quando usar | Exemplo simples |
| :--- | :--- | :--- | :--- |
| `trim($valor)` | Remove espaços no início e no fim da string | Limpar texto digitado pelo usuário | `$nome = trim($_POST['nome'] ?? '');` |
| `htmlspecialchars($valor, ENT_QUOTES, 'UTF-8')` | Converte caracteres especiais em entidades HTML seguras | Exibir dados na tela sem risco de XSS | `echo htmlspecialchars($_POST['nome'] ?? '', ENT_QUOTES, 'UTF-8');` |
| `filter_var($valor, FILTER_VALIDATE_EMAIL)` | Valida formato de e-mail | Campos de e-mail | `filter_var($email, FILTER_VALIDATE_EMAIL)` |
| `filter_var($valor, FILTER_VALIDATE_INT)` | Verifica se o valor é inteiro válido | Idade, código, quantidade | `filter_var($_POST['idade'] ?? '', FILTER_VALIDATE_INT)` |
| `filter_var($valor, FILTER_VALIDATE_FLOAT)` | Verifica se o valor é número decimal válido | Preço, peso, altura, salário | `filter_var($_POST['preco'] ?? '', FILTER_VALIDATE_FLOAT)` |
| `isset($variavel)` | Verifica se uma variável existe e não é `null` | Garantir que o campo foi enviado | `if (isset($_POST['nome'])) { ... }` |
| `empty($valor)` | Verifica se o valor está vazio | Campos obrigatórios | `if (empty($_POST['senha'])) { ... }` |
| `strlen($valor)` | Retorna o tamanho da string | Exigir mínimo ou máximo de caracteres | `if (strlen($senha) < 6) { ... }` |
| `in_array($valor, $lista, true)` | Verifica se o valor pertence a uma lista permitida | `select`, `radio`, opções válidas | `in_array($categoria, ['A','B','C'], true)` |
| `is_numeric($valor)` | Confirma se o valor é numérico | Validação de número | `if (is_numeric($_POST['quantidade'])) { ... }` |
| `preg_match($padrao, $valor)` | Valida por expressão regular | CPF, CEP, telefone, senha forte | `preg_match('/^\d{5}-\d{3}$/', $cep)` |
| `filter_input(INPUT_POST, 'campo', FILTER_SANITIZE_SPECIAL_CHARS)` | Captura e limpa dados da requisição | Ler entradas com segurança | `$nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);` |

>obs: use `htmlspecialschars()` ao exibir valor em HTML => converte caracteres especiais em entidades correspondentes em HTML, evitando que o código seja interpretado erradamente pelo navegador. É usado principalmente na segurança web, para evitar ataques Cross-Sites-Scriptinf(XXS).


#### Preservação de Estado em Formulários (*Sticky Form*)

A técnica do **Sticky Form** consiste em imprimir de volta o valor no atributo "value" do input, os dados que o usuário acaba de digitar, são devolvidos aos inputs caso ocorra algum erro de validação de dados no envio.

**Exemplo de Uso:**

```php
<div class="campo">
    <label for="nome">Nome Completo</label>
    <input type="text" id="nome" name="nome" 
            value="<?= htmlspecialchars($dadosFormulario['nome'] ?? '') ?>"
            class="<?= isset($erro['nome']) ? 'input-erro' : '' ?>">
    <?php if (isset($erro["nome"])): ?>
        <span class="erro-texto"><?= $erro["nome"] ?></span>
    <?php endif; ?>
</div>
```

--- 

### Semana 7 - Segurança no BackEnd - Sanitização, Validação e Proteção contra XSS

**1º Mandamento do Desenvolvidor BackEnd**

> Nunca Confie no Usuário: Toda entrada de dados vinda de fora do servidor é potencialmente maliciosa até que seja rigorosamente validada, sanitizada e codificada.

Quando você disponibiliza um campo de texto em um site, qualquer pessoa  conectada a internet pode digitar códigos maliciosos em vez de texto. Se o código de tratamento, a ordem de execução de código abrirá portar para a invasão devastadora do sistema.

**A Anatomia de um Ataque: O que é Cross-Site Scripiting (XSS)**

O XSS ocorre quando uma aplicação web inclui dados não confiáveis em uma página web sem a devida validação ou escape de caracteres. Isso, permite que um atacante execute scripts maliciosos de outro usuário que visitam o site.

**As Principai Modalidades de Ataques:**

1. *Roubo de Sessão (Cookies Stealing):* O JavaScript injetado lê os cookies de autenticação da vítima (document.cookie) e os envia para o servidor do atacante, permitindo que ele faça login na conta da vítima sem precisar da senha.

2. *Desconfiguração do Site (defacement):* Alteração visual do site, inserindo mensagens falsas, banners ofensivos ou formulários de logins fraudulenos (phising interno).

3. *Redirecionamento Malicioso:* Força o navegador da vítima a abrir sites com vírus ou páginas clonadas de banco.

4. *Captura de Telas (Keylogger):* Grava tudo que a vítima digita enquanto a página estiver aberta.

**Os Vetores de Ataques Mais Frequentes:**

Nem todo ataque XSS usa a tag óbvia `<script>`. Desenvolvedores que tentam bloquear XSS apenas "apagando a palavra script" são facilmente burlados por atacantes:

| Vetor de Injeção | Como funciona o ataque? |
| :--- | :--- |
| `<script>alert('XSS')</script>` | Injeção direta de bloco de script executável pelo navegador. |
| `<img src="invalido.jpg" onerror="alert('XSS')">` | O navegador tenta carregar a imagem inexistente e dispara o evento `onerror` com o JavaScript. |
| `<svg onload="alert('XSS')">` | O navegador renderiza o elemento gráfico SVG e executa o evento `onload`. |
| `<a href="javascript:alert('XSS')">Clique</a>` | O clique no link executa a pseudo-URL com JavaScript em vez de abrir um site. |
| `"><script>alert('XSS')</script>` | Usado quando o dado é impresso dentro de um `<input value="...">`, quebrando o atributo e injetando a tag. |

#### **A Tríade de Defesa: Validação, Sanitização e Escapamento**

1. **Validação**: Verifica se o dado recebido atente aos requisitos exatos do sistema (tipo, tamanho do dado, formato).

Ex: verificar se o e-mail possui `@` e domínio válido (`filter_var($email, FILTER_VALIDATE_EMAIL)`).

2. **Sanitização**: Tranforma o dado para adequa-lo ao formato desejado, removendo caracteres indesejados.

Ex: Remover no início e fim (`trim($nome)`).

3. **Escapamento/Codificação de Saída**: é o ato de converter caracteres especiais de linguagem HTML em suas respectivas **Entidades HTML** no momento exato que eles são impressos na tela.

Ex: usar `htmlspecialchars()`

```mermaid

flowchart

    A[Entrada de Dados GET/POST]
    B{1. Validação}
    C[2. Sanitização]
    D[Processamento]
    E[3.Escapamento]
    F[TML/UI]

    A --> B
    B --(Inválida)--> A
    B --(Válida)--> C
    C --(Limpa e Formata)--> D
    D --> E
    E --(Converter Caracteres HTML)--> F

```

#### **A Ferramenta Principal: `htmlspecialchars()`**

É o principal mecanismo do PHP para neutralizar XSS na camada de Apresentação (UI)

**Como a conversão de entidades HTML funciona?**

| Caractere Original | Entidade HTML Gerada | Efeito no Navegador |
| :---: | :---: | :--- |
| `<` | `&lt;` (*Less Than*) | O navegador exibe `<` na tela, mas **não cria uma tag**. |
| `>` | `&gt;` (*Greater Than*) | O navegador exibe `>` na tela sem fechar tags. |
| `"` | `&quot;` (*Quotation Mark*) | Não quebra atributos HTML `<input value="...">`. |
| `'` | `&#039;` ou `&apos;` | Protege strings envoltas em aspas simples. |
| `&` | `&amp;` (*Ampersand*) | Evita interpretação incorreta de entidades. |


**A Sintaxe no PHP**

```php
string htmlspecialchars(
    string $string,
    int $flags = ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5,
    ?string $enconding = "UTS-8"
)
```
- `ENT_QUOTES`: Converte tanto aspas duplas quanto aspas simples
- `ENT_SUBSTITUTE`: Substitui sequências de bytes inválidos por caracteres de substituição Unicodee em vez de retornar uma string vazia
- `ENT_HTML5`; Aplica a tabela de entidade compatíveis com a especificação HTML5
- `UTF_8`: Garante que caracteres de lingua portuguesa como "ç", "ã", "é" sejam preservados sem corrupção.

**A Função helper de Escapamento**

Para não digitar essa linha extensa em todas as partes de saída de texto para HTML, od desenvolvedores profissionais criam uma função auxiliar curta:

```php
function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

<P>Comentário: <?= e($cometárioUsuario) ?></p>
<input type="text" name="nome" value"<?= e($nomeUsuário) ?>" />

```

#### **Validação e Sanitização com `filter_var()`**

O PHP possui a biblioteca de filtros nativos `filter_var()`.

```php
<?php
declare(strict_types=1);

// 1. Validação de E-mail
$email = "usuario.teste@senai.br";
if (filter_var($email, FILTER_VALIDATE_EMAIL) !== false) {
    // E-mail válido
}

// 2. Validação de Número Inteiro com Limites (Range)
$idade = "25";
$opcoesIdade = [
    'options' => [
        'min_range' => 16,
        'max_range' => 120
    ]
];
if (filter_var($idade, FILTER_VALIDATE_INT, $opcoesIdade) !== false) {
    // Idade é um inteiro entre 16 e 120
}

// 3. Validação de URLs (Links)
$website = "https://www.sp.senai.br";
if (filter_var($website, FILTER_VALIDATE_URL) !== false) {
    // URL possui protocolo e formato válidos
}

// 4. Validação de Endereço IP
$ip = "192.168.1.100";
if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
    // IP válido
}

```
---

### Semana 8 - Persistência de Dados com Banco de Dados Relacional (Postgres) e Conexão PDO

**Tema:** Camada de acesso a Dados, Driver PDO (PHP Data Objects), Driver `pdo_pgsql`, Padão Singleton, Isolamento de Credenciais (.env) e Tratamento de Exceções (PDOExecption)

#### **1. Da memoria Volátil ao Banco de Dados**

Em sistemas corporativos de grande porte, arquivos planos (.txt .json) não oferecem a segurança, integridade, concorrência e velocidade necessárias para armazenamento de dados. Então é aqui que o `BackEnd encontra o Banco de Dados Relacional`.

Banco de Dados Relacional Permitem:

- Conectar a lógica de programação server-side ao Sistema de Gerenciamento de Banco de Dados (SGBD)
- Garantindo persistência definitiva e segura dos registros
- Aplicando integridade referencial, contraints, consultas otimizadas e propriedade ACID aprendidas na disciplina de Banco de Dados

> obs: Atomicidade, assegura que cada transação seja única. Consistência, respeite todas as regras, restrições e chaves definidas, garantindo a validade da transação. Isolamento, transações de forma independente. Durabilidade, transações são confirmadas, garantindo a persistência permanente.

```mermaid
flowchart TB
    navegador["Navegar Web(Cliente/Front)"]
    servidor["Servidor PHP(Processa as Regras de Negócio)"]
    baco["SGBD(Base deDados Persistente)"]

    navegador --> |"Requisição HTTP"| servidor
    servidor --> |"Driver PDO"| banco
    servidor --> |"Resposta HTML/JSON"| navegador

```

#### **2. O que é PDO (PHP Data Objects)?**

O `PDO` é uma camada de abstração de acesso a dados integrada ativamente ao PHP. Ele fornece uma interface uniforme e orientada a objetos para se comunicar com multiplos sistemas de banco de dados (PostgresSQL, MySQL, SQLite, OracleSQL, SQLServer)

```mermaid
flowchart TB
    aplicacao[Aplicação PHP - Controller, Services, Models]
    pdo[Interface PDO - Métodos: query, prepare, execute]

    driver[Driver PDO_PGSQL]
    drivermysql[Driver PDO_MYSQL]
    driveroracle[Driver PDO_OCI]

    postgres[Banco PostgresSQL]
    mysql[Banco MySQL]    
    oracle[Banco Oracle SQL]

    aplicacao --> pdo
    pdo --> driver
    pdo --> drivermysql
    pdo --> driveoracle
    driver --> postgres
    drivermysql --> mysql
    driveroracle --> oracle
```

#### **3. Vantagens do uso do PDO**

- **Portabilidade de código**: Os méetodos de conexão, consulta e transações são identicos, independente do banco utilizado. Se o cliente migrar do banco PostgreSQL para outro SGBD, o programador apenas altera a string DSN de conexão, preservando toda a lógica de acesso já criada.
- **Suporte Nativo**: A Prepared Statements: O PDO foi projetado para trabalhar com consultas nativas, oferecendo a defesa contra a ataques de `SQL Injection`
- **Tratamento Orientado a Objetos com Execptions**: Em vez de retornar códigos de erros, o PDO lança uma instância da classe especializada `PDOException`

**A Sintaxe da Conexão PDO: DSN(Data Source Name)**

Para que o PDO saiba onde o banco está localizado, em qual porta abrir, utilizamos a strig padronizada `DSN`

```text
pgsql:host=127.0.0.1;port=5432;dbname=seu_banco
    |           |            |           |
    |           |            |           └─ Nome da base de dados relacional (nome do banco)
    |           |            └─Porta padrão do Banco de Dados PostgresSQL(5432)
    |           └─ Endereço IP ou hostname do servidor
    └─ Identificador do driver do SGBD (pgsql) - PostgreSQL
```

#### **4. A Configuração de PDO**

Ao instanciar um objeto PDO, devemos configurar quatro flags essenciais que determinam como o driver se comportará frente a erros e consultas

```php
$opcoes = [
    //1. flag: Lança exceções imadiatamente quando ocorrer qualquer erro SQL
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

    //2. Retorna registros apenas com nomes das colunas (Eliminar duplicidade numérica)
    PDO:: ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    //3. Desatica emulação e utiliza prepared statements nativos
    PDO:: ATTR_EMULATE_PREPARES => false,

    //4. Limita a 5 segundos para tentar a conexão com o servidor do BD
    PDO:: ATTR_TIMEOUT => 5
];
```

**Detalhamento das Flags**:
- PDO;;ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION : por padão o PDO pode falhar silenciosamente e retorna apenas `false`. Ao ativar o ERR_MODE força o PHP a disparar uma `PDOException`, permitindo que o nosso código interprete qualquer erro em um bloco `try-catch`.
- PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC : por padrão o métodos `fetch()` retorna um array duplicado contendo índices numéricos `[0,1]` e associativos `["id","código_máquina] `. Definir `FETCH_ASSOC`reduz o consumo de memória RAM pela metade e entrega coleções limpas.
- PDO::ATTREMULATE_PREPARES => false : Garante que o PHP envie a consulta e os parâmetros separados diretamente para o planejador do BCD processar, blindando a aplicação contra ataques sofisticados de `SQL_injection`.

---

#### **5. Proteção de Credenciais**

Um dos erros mais graves cometidos por desenvolvedores iniciantes e escrever dados de conexão diretamente dentro do códio:

```PHP
// Péssima prática de código
$pdo = new PDO("pgsql:host=localhost;dbname=producao", "postgres", "senha123456");
```

Se esse arquivo for versionado e enviado para o GitHub:
1.Suas senhas de produção ficam publicas
2. Robôs malicioso varrem repositóros à produra de crendenciais expostas para invadir banco de dados e sequestrar informações (ataques e Ransoware)
3. A empresa é penalizada por violação da **LGPD(Lei geral de Proteção de Dados)**

**A Abordagem Segura: usando Arquivos de Configuração Isolados (`.ini` ou `.env`)**

Isolamos as credenciais em um arquivo externo protegido que **nunca entra no Git**:

```ini
; confi/database.ini
[database]
db_driver   = pqsql
db_host     = 127.0.0.1
db_port     = 5432
db_name     = producao
db_user     = postgres
db_pass     = senha12345
```

No arquivo `.gitignore`do projeto:

```text
config/database.ini
.env
logs/*.log
```
---

#### **6. Padão Singleton de Conexão**

Imagine um aplicação Web com 500 usuários simultaneamente. Se cada script, finção execultar `new PDO()` sempre que precisar consultar o banco, teremos milhares de conexões de redes abertas desnecessariamente.

No SGBD(PostgreSQL), cada conexão abarte cria um processo no sistema operacional dedicado. Abrir conexões repetidas esgota rapidamente o limites configurando (`max_connection`) do BCD gerando erro:
`Fatal Error; sorry, too many clients already`

**Como o Singleton Resolve Issso**

O padrão `Singleton` garante que **apenas uma única instancia de PDO exista por requisição**, reutilizando-a em qualquer ponto do sistema.

**As Configurações do Singleton**:
1. **Construtuor Privado** (`private function_constructor`): Impede que outros arquivos instanciem uma nova conexão
2. **Propriedade Estáticas Privadas** (`private static ?PDO $instancia = null`): Armazena a conexão aberta.
3. **Método de Acesso Estático Público** (`public static function obterConexão():PDO`): A conexão é criada pelo método, se já existir uma conexão apenas devolve a conexão já existente, sem a necessidade de criar uma nova.
4. **Bloqueio de Clonagem e Desrealização** (`_clone` e `_wakeup`): Garante que ninguém oonsiga duplicar o objeto de conexão.
---

#### **7. Tratamento de Falhas com `PDOException`**

Quando uma tentativa de conexão falha (servidor desligado, senha incorreta, porta inacessível), o PDO lança uma Exceção (`PDOException`). Então devemos tratar esse erro.

**Práticas Recomendas de Segurança** (AppSec):

* **Para o Usuário**: Exibir mensagens amigáveis e genéricas: *Não foi possível processar sua solicitação. tente novamente mais tarde*
* **Para a Equipe de Desenvolvimento**: Gravar os detalhes técnicos completos com timestamp em uma arquivo de log seguro (`logs/database.log`).
---

### Semana 9 - CRUD Completo com Prepared Statement e Proteção contra SQL Injection

**Tema:** Operações CRUD Completas, Vulnerabilidade SQL Injection (OWASP Top dos problemas de CiberSegurança), Consultas com PDO (`prepare`, `bindValue`, `execute`), Marcadores Nomeador e Padrão rquitetura DAO (Data Access Object).

#### **1. As Operações CRUD** 

Em qualquer organização, o objetivo central de sistema de software é manipular informações com segurança, velocidade e consistência. para que isso aconteça, as operações fundamentais, que todo desenvolvedor BackEnd deve dominar com perfeição são 4 conhecidas pelo acrônimo **CRUD**

```mermaid
flowchart TB
    subgraph CRUD ["As 4 Operações Fundamentais"]
        C["<b>C</b>reate (Criar)"] -->|"Comando SQL"| SQL_I["INSERT INTO ..."]
        R["<b>R</b>ead (LER)"] -->|"Comando SQL"| SQL_S["SELECT ... FROM ..."]
        U["<b>U</b>pdate (Atualizar)"] -->|"Comando SQL"| SQL_U["UPDATE ... SET ... WHERE ..."]
        D["<b>D</b>elete (Excluir)"] -->|"Comando SQL"| SQL_U["DELETE FROM ... WHERE ..."]
        end

        style C fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
        style R fill:#dbeafe,stroke:#2563eb,stroke-width:2px,color:#1e3a8a
        style U fill:#fef9c3,stroke:#ca8a04,stroke-width:2px,color:#713f12
        style D fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d

```

Na Semana 08, aprendemos conexão usando PDO e padrão Singletom. Agora, vamos dar vida a essa conexão: aprenderemos a inserir novos registros, consultar dados com filtros dinâmicos e remover com segurança os dados do banco.

#### **2. A Maior Ameaça da História da WEB: SQL Injection (SQLi)

Antes de escrever a query de manipulação, precisamos aprender sobre os perigos que cercam o banco de dados

A vulnerabilidade `SQL Injection` ocupa o  topo das listas de falha de segurança cibernética, Ela ocorre quando um desenvolvedor comete o erro gravíssima de **concatenar entradas fornecidas pelo usuário diretamente na instrução SQL**

**Exemplo de Código Proibido**:

```php
// Código Vulnerável e Perigoso - Nunca Faça isso
$usuario = $_POST["usuario"];
$senha = $_POST["senha"];
// o invasor digita: admin' --

$sql = "SELECT * FROM usuario WHERE login = '". $usuario . "' AND senha = '" . senha . "'";
$resultado = $pdo->query($sql);
```
**O que acontece quando o atacante digita `admin ' --`?**

```sql
SELECT * FROM usuarios WHERE login = 'admin'--' AND senha = '...'
```

1. A aspa digitada pelo atacante fecha a string do login antecipadamente
2. o operador `--` no PostgreSQL indica o **início de um comentário** pelo motor do banco
3. O restante da query (a validação da senha!) é **ignorada** pelo motor de busca do banco
4. **Resultado**: o invasor faz login instantaneamete na conta do administrador sem precisar saber a senha!
---

#### **3. Cenários de SQL Injection**

| Tipo de Injeção | Payload Injetado pelo Invasor | Consequência no PostgreSQL |
| :--- | :--- | :--- |
| **Bypass de Autenticação** | `' OR '1'='1` | A condição torna-se sempre verdadeira, retornando o primeiro usuário da tabela (geralmente o administrador do sistema). |
| **Exfiltração de Dados (UNION SQLi)** | `' UNION SELECT id, nome, senha FROM usuarios --` | O invasor anexa tabelas sigilosas inteiras no resultado da consulta visível na tela, violando a LGPD. |
| **Destruição / Adulteração (Stack Queries)** | `'; DROP TABLE pecas_industriais; --` | Dependendo do driver e das permissões do usuário, o invasor encerra a consulta atual e executa comandos de destruição em massa. |

#### **4. A Defesa Contra SQL Injection**

Para eliminar vulnerabilidades usa-se a **Prepared Statemensts (Consultas Preparadas com PDO)**

```mermaid
sequenceDiagram
    autonumber
    participant App as Aplicação PHP
    participant SGBD as Motor PostgreSQL

    Note over App, SGBD: Fluxo Seguro com Prepared Statement
    App->>SGBD: 1. PREPARE: "SELECt * FROM usuarios WHERE login = : user"
    Note over SGBD: Compila a query, gerando o plano de execução<br/>e define que :user É ESTRITAMENTE DADO!
    SGBD->>App: Query compilada pronta para receber parâmetros
    App->>SGBD: 2. EXECUTE: [':user' => "admin' --"]
    Note over SGBD: O banco busca literalmente um usuário<br/>cujo nome seja "admin ' --". Nenhuma tag vira código!
    SGBD->>App: Retorna registro ou vazio (Sem invasão!)

```

#### **5. Marcadores/Denominadores Nomeados**

O PDO aceita dois formatos de marcadores em prepare statement

**1. Posicionais (`?`)**

```php
// funciona, mas é sujeito a erros de contagem de parâmetros em queries longas
$sql = "INSERT INTO pecas (SKU, descricao, preco) VALUE (?, ?, ?);
$stmt = $pdo->prepare($sql);
$stmt->execute([sku, $descricao, preco]);
```

**2. Nomeação (`:nome`) - Padrão Recomendado**

```php
// Autoexplicativo, altmente legivel e à prova de inversão de ordem
$sql = "INSERT INTO pecas (sku, descricao, preco) VALUE (:sku, :desc, :preco)";
$smt = $pdo->prepare($sql);
$stmt->execute([ // usa-se um vetor chave valor para determinar a nomeação dos valores atribuidos
    ":sku" => $sku,
    ":desc" => $descricao,
    ":preco" => $preco
]);
```

#### **6. Método de Vinculação: `binfValue()` Vs. `bindParam()`**

Ao associar parâmetros a uma consulta `prepare`, pode-se utilizar depois métodos com comportamentos distintos. O `bindValue()` ou o `bindParam()`, o primeiro vincula um valor fixo no momento da chamada, enquanto o segundo vincula uma variável por referência e só avalia o valor real quando a consulta é executada.

**Exemplo `bindValue()`**: Associa o valor exato da variável naquele momento. É mais comum e seguro para 95% dos casos de uso.
```php
//mai recomendado
$id =10;
$stmt->binfValue(":id", $id, PDO::PARAM_INT);
$id = 20; //não altera o valor que já foi passado no bindValue!
$stmt->execute(); //executa com id = 10
```

**Exemplo `bindParam()`**: Associa a variável como referência de memória (`&`). O valor é lido no momento exato da chamada `execute`. usar apenas em loops ou situações específicas que precisa alterar o valor repetidamente.
```php
$id = 10;
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$id = 20; //altera o valor da referência
$stmt->execute(); //executa com id = 20
```

> obs: Tipagem Explícitas com Constantes do PDO:
> Para Garantir que o PostgreSQL interprete corretamente o tipo de dado, informe sempre a constante correspondente:
> * `PDO::PARAM_INT`: Para chaves primárias, quantidades e inteiros.
> * `PDO::PARAM_STR`: Para textos, strings, datas e números decimais (`NUMERIC`).
> * `PDO::PARAM_BOOL`: Para valores booleanos (`true`/`false`).
> * `PDO::PARAM_NULL`: Para passar valores nulos explícitos.

#### **7. O Padrão de Arquietura DAO(DATA ACCESS OBJECT)**

Em aplicações profissionais,o comando SQL nunca devem ser escritos diretamente dentro de arquivos de interface visual (como páginas HTML ou controladores de tela)

Para separar a **lógica de apresentação** da **lógica de acesso a dados**, usa-se o padrão de projetos **DAO(Data Access Object)**:

```mermaid
flowchart LR
    A["Interface Web/Controlador<br/>(index.php)"]
    B["Classe DAO<br/>(LogicaDAO.php)"]
    C["SGBD<br/>(banco_dados)"]

    A -->|"Chama métodos:<br/>salvar(),listar(),excluir()"| B
    B -->|"Executa Prepared Statement<br/>via PDO"| C
```
---

### Semana 10 - Sessões, Cookies e Autenticação Segura

**Tema:** Gestão de Estado com HTTP, Ciclo de Vida da Sessãoo (`$_SESSION`), Cookies, Hashing de Criptografia, Middlewares de Autenticação.

#### **O Protocolo HTTP: Como ele lembra de você?**

O Protocolo HTTP é totalmente **STATELESS (sem armazenamento de estado)**. Isso significa que o servidor web trada cada requisição HTTP de forma isolada, como se fosse a primeira vez que ele estivesse interagindo com o usuário do sistema.

Para resolver esse problema sem obrigar o usuário a digitar o login e a senha novamente a cada clique fazmos o seguinte:
1. Ao fazer o login bem-sucedido, o servidor entrega ao cliente uma **comanda/pulseira VIP numerada** (um indentificador de sessão único e aleatório).
2. O navegador armazena essa comanda/pulseira em um **Cookie**.
3. A cada nova página solicitada, o navegador apresenta automaticamente essa pulseira no cabeçalho da requisição.
4. O PHP lê o número da comando/pulseira, localiza os dados do usuário armazenados na memória do servidor (`$_SESSION`) e reconhece quem é ele!

**Situação sem Armazenamento de Cookie e SESSION**

```mermaid
sequenceDiagram
    autonumber
    participant Client as Navegador do Usuário
    participant Servidor as Servidor PHP/BD

    Cliente->>Servidor: 1. POST /login.php (Usuário envia email e senha)
    Servidor-->>Cliente: 2. HTTP 200 OK (Credenciais válidas! Redireciona)
    Note over Servidor: A conexão TCP é encerrada. O servidor esquece do Usuário

    Cliente->>Servidor: 3. GET /dashboard.php (Usuáro tenta ler os relatórios)

    Note over Servidor: Servidor: "Quem é você? Nunca te vi antes!"
    Servidor -->> Cliente: 4: HTTP 302 Redirect -> login.php
```

**Situação com Armazenamento de COOKIE E SESSION**

```mermaid
sequenceDiagram
    autonumber
    participant Navegador as Navegador do Usuário
    participant PHP as Servidor PHP
    participant Sessao as Armazenamento de $_SESSION

    Navegador->>PHP: POST /login.php (envia usuário e senha)
    PHP->>PHP: Valida as credenciais
    PHP->>Sessao: Armazena os dados do usuário em $_SESSION
    Sessao-->>PHP: Retorna o ID da sessão
    PHP-->>Navegador: Resposta com Set-Cookie: PHPSESSID=<ID da sessão>
    Note over Navegador: Guarda o ID da sessão no cookie
    Navegador->>PHP: GET /dashboard.php com Cookie: PHPSESSID=<ID da sessão>
    PHP->>Sessao: Busca os dados associados ao ID da sessão
    Sessao-->>PHP: Retorna os dados do usuário
    PHP-->>Navegador: Exibe o dashboard autenticado
```

#### **Como funciona o COOKIE HTTP**

Um **Cookie** é uma pequeno arquivo de texto (geralmente limitado a 4kb) gravado pelo navegador a pedido do servidor através do cabeçalho de resposta `Set-Cookie`.

**Cookies podem vazar informação?**

Sim, se um cookie de sessão for configurado com parâmetros desprotegidos, qualquer script malicioso injetado na página (XSS) pode roubar a sessão do usuário logado.

**Para evitar problemas de segurança em Cookies:**

| Flag de Segurança | O que ela faz? | Por que é indispensável? |
| :--- | :--- | :--- |
| **`HttpOnly`** | Impede que scripts JavaScript executem leitura no cookie via `document.cookie`. | **Neutraliza o roubo de sessão via XSS!** Mesmo que haja uma falha de injeção de script na tela, o navegador proíbe o JavaScript de ler o identificador de sessão. |
| **`SameSite=Lax`** | Restringe o envio do cookie apenas a navegações originadas do próprio domínio. | **Protege contra ataques CSRF** (*Cross-Site Request Forgery*), impedindo que links externos forjem ações logadas. |
| **`Secure`** | Garante que o cookie só seja transmitido em conexões criptografadas com **HTTPS**. | Impede que bisbilhoteiros em redes Wi-Fi públicas interceptem a sessão em trânsito (*Man-in-the-Middle*). *(Em ambiente local de desenvolvimento sem SSL, pode ser desativado temporariamente).* |

---

#### **O Ciclo de Vida da Sessão em PHP: `$_SESSION` no Servidor**

Enquanto os cookies residem no Navegador, od dados da sessão ficam armazenados com **privacidade total dentro do servidor** (em arquivos temporários na memória).

```mermaid
flowchart TB
    subgraph Cliente["Cliente-Side(Navegador)"]
        cookie["Cookie de Sessão"]
    end

    subgraph Servidor["Server-Side(Servidor)"]
        memoria["Superglobal $_SESSION"]
        disco["Token"]
    end

    Cliente -->|"Interage com o UI"| cookie
    cookie -->|"Envia Token no Header HTTP"| Servidor
    Servidor -->|"Lê Token e Carrega Dados"| memoria
    memoria <-->|"Persistência em Disco"| disco
    Servidor -->|"Garante A Autenticação do Usuário"| Cliente

    style cookie fill:#fed7aa,stroke:#ea580c,stroke-width:2px,color:#7c2d12
    style memoria fill:#bbf7d0,stroke:#16a34a,stroke-width:2px,color:#14532d
    style disco fill:#e2e8f0,stroke:#64748b,stroke-width:2px,color:#1e293b   

```

**Sintaxe Essencial do PHP para Sessões**

```php
//configurando a sessão com funções pré-definidas no PHP (documentação)

//1. Configurar as flags dos cookies antes de abrir a sessão
session_set_cookies_params([
    "lifetime" => 0,    //Cookie expira ao fechar o naegador
    "path"     => "/"   //válido para todo o domínio do site
    "httponly" => true  //Proteção contra XSS
    "samesite" => "Lax" //Proteção contra CSRF
]);

//2. Iniciar ou restaurar a session ativa
session_start();

//3. Gravar os dados na sessão (após validar o Login)
//usar a superglobal ($_SESSION) para isso
$_SESSION["usuário_id"] = 10;
$_SESSION["usuario_perfil"] = "ADMIN";

//4. Permitir a leitura dos dados em qualquer página do meus site
$idLogado = $_SESSION["usuario_id"] ?? null; //se o usuário não tiver feito login a session é null 

```
---

#### **Criptografia de Senhas**

No passado, desenvolvedores armazenavam senhas utilizando funções de integridade como `md5($senha)` ou `sha1($senha)`.

> O MD5 foi quebrad em 2004 e o SHA1 foi quebrado em 2017.

#### **A Solução Moderna é Criptografia com uso de Hash**

O padrão de Criptografia Moder é o **Argon2id**, complementado pelo **Bcrypt**

**Características da Criptografia de Hash**:
1. **Unidirecional(One-Way):** É matematicamente impossível descriptografar o hash para recuperar a senha original.
2. **Salt Automático e aleatório:** A cada execução, a função gera um vetor de `salt` unic de 16 bytes. Mesmo que 2 pessoas tenham a mesma senha, os hashes gerados serão completamente diferentes!
3. **Custos Ajustáveis:** è possível calibrar quanto tempo e quanta memória o algorítmo levará para calcular o hash.

**Sintaxe Profissional de Cryptografia Moderna**

```php
$senhaInformada = $_POST["senha"];
$hashDoBanco    = $usuario["senha_hash"];

//gerar a hash utilizando Argon2id (ou Bcrypt)
$hash = password_hash($senhaInformada, PASSWORD_ARGON2ID);
//Saída: $argon2id$v=19m653r94kq2-3ddsllwpw,bcedk... (comprimento ~96 a 128 chars)

//O processo de verificação
if(password_verify($senha_informada, $hashDoBanco)){
    //Senha Correta
}else {
    //Senha incorreta
}

```

>[!Aviso]
>Nunca tente fazer (password_hash($senha) === $hashDoBanco)
>Como o `password_hash` gera um salt aleatório a cada milisegundo, a comparação por igualdade **sempre dará falso**
>A verificação deve ser feita **exclusivamente com a função nativa `password-verify()`

---

#### **Arquitetura de Autenticação: Middleware**

Para impedir que visitantes não logados acessem páginas privadas (como dashboard.php ou relatorios.php), criamos interceptadores chamados **Guard (Middlewares de Proteção)**. 

```mermaid
flowchart TD
    req["Requisição do Navegador<br/>GET(dashboard.php)"] --> guard["Middleware: guard.php"]

    guard --> check1{"$_SESSION[usuario_id existe?]"}
    check1 -- Não --> kick1["header(login.php)"]

    check1 -- Sim --> allow["header(dashboard.php)"]
```

**Como usar o guard.php**:

Em todas as páginas restritas do sistema a **primeira linha de código** após o `declare(strict_types=1)` será:

```php
require_once __DIR__ . "/src/guard.php";
```

Se a pessoa não estiver autenticada ou não tiver o perfil de acesso, ela é expulsa antes mesmo que qualquer bytes de HTML seja renderizado.

---

### Semana 11 - Programação Orientada a Objetos em PHP

**Tema:** Paradigma de POO, Os 4 Pilares da Orientação a Objetos (Abstração, Encapsulamento, Herança e Polimorfismo), Classes e Instância, Construtores, Modificadores de Acesso (Private, Protected, Public) e Modelagem de Dados.

#### **Do Procedural à Orientação a Objetos**

Manipulação de variáveis, laços de repetição de funções de forma linear, ou seja, todo o código é escrito em um monobloco (`código em um único arquivo de programação`). Essa abordagem resolve problemas lineares com maestria, mas colapsa rapidamente quando sistemas crescem em escala, complexidade e criticidade re regras de negócio.

Na programação procedural:

1. **Os dados estão expostos:** Qualquer função pode alterar qualquer campo a qualquer momento.
2. **As regras de validação ficam dispersas:** Cada tela precisa checar uma fução, gerando dezenas de `if/else` duplicados espalhados pelo código. Se uma regra mudar,o desenvolvedor precisa lembrar de atualizar todos os arquivos de sistema.
3. **Não há garantias de invariantes:** É impossível garantir que um dados semp0re permaneça em estado consciente.

**O que é Paradigma Orientado a Objetos (POO)?**

Na **POO**, em vez de sparar funções de uma lado e dados soltos do outro, nós unimos *dados (atribuidos)* e as *funções que manipulam esses dados (métodos)* dentro de uma única estrutura chamada **Objeto**.

**Quadro Comparativo Procedural Vs PDO:**

| Aspecto | Paradigma Procedural | Paradigma Orientado a Objetos (POO) |
| :--- | :--- | :--- |
| **Unidade Fundamental** | Procedimentos e Funções soltas | Classes e Objetos |
| **Proteção de Dados** | Nenhuma (dados globais ou em arrays abertos) | Alta (Encapsulamento com atributos privados) |
| **Reuso de Código** | Inclusão de scripts (`require_once`) e cópia | Herança (`extends`), Composição e Interfaces |
| **Tratamento de Variações** | Blocos gigantes de `switch` e `if/else` | Polimorfismo e Classes Abstratas |
| **Manutenibilidade** | Complexa à medida que a base de código cresce | Alta, modular, testável e pronta para arquiteturas corporativas (MVC, DDD, Clean Architecture) |

#### **Anatomia de uma Classe**

- **Classe**: é molde, a planta baixa, o projeto de engenharia. Ela descreve quais atributos(dados) e comportamentos(métodos) as entidades daquele tipo possuirão. Ela reside no código-fonte e não ocupa espaço dinâmico de dados na memória.
- **Objetos**: É o produto final construido a partir do molde, uma instância real, palpável e viva alocada na memória do servidor durante o ciclo de execução.

```mermaid
flowchart TD
    molde["Classe: Conta|Bancaria<br/>(Molde / Definição de Atributos e Métodos)"]

    molde -->|"new ContaBancaria()"| obj1["Objeto 1 em Memória<br/>Titular: Carlos<br/>Agência: 001<br/>Saldo: R$1.500,00"]
    molde -->|"new ContaBancaria()"| obj2["Objeto 2 em Memória<br/>Titular: Douglas<br/>Agência: 001<br/>Saldo: R$4.200,00"]
    molde -->|"new ContaBancaria()"| obj3["Objeto 3 em Memória<br/>Titular: Eduardo<br/>Agência: 003<br/>Saldo: R$850,00"]

    style molde fill:#e0e7ff,stroke:#4338ca,stroke-width:2px,color:#312e81
    style obj1 fill:#dcfce7,stroke:#15803d,stroke-width:2px,color:#14532d
    style obj2 fill:#dcfce7,stroke:#15803d,stroke-width:2px,color:#14532d
    style obj3 fill:#dcfce7,stroke:#15803d,stroke-width:2px,color:#14532d
```

**O Ciclo de Instanciamento de Objetos**

Ao instanciar um objeto com a instrução `new`, o PHP invoca o método construtor especial `__constructor()`. E usamos a palavra-chave `$this` para fazer referência direta e exclusivamente ao **atributo que está sendo executado pelo código naquele momento**.

```php

class ConstaBancaria{
    //Declaração tradicional de atributos tipados
    private string $titular;
    private int $agencia;
    private float $saldo;

    //Método construtor
    public function __constructor (string $titular, int $agencia, float $saldo){
        $this->titular = titular; //$this->titular refere-se aos atributos de classe
        $this->agencia = agencia; //$this->agencia refere-se aos atributos da classe
        $this->saldo = saldo; //$this->saldo refere-se aos atributos da classe
    }

    //método de acesso
    public function getSalso(): float{
        retrn $this->saldo;
    }
}

//Instanciando dois objetos completamente independentes
$conta1 = new ContaBancaria("Carlos", 001, 100.00);
$conta2 = new ContaBancaria("Douglas", 003, 500.00);

echo $conta1->getSaldo(); //Exibe 100.00
echo $conta2->getSaldo(); //Exibe 500.00
```

> [!OBS:]
> **Alocação de Objetos na Memória**
> No PHP, variáveis que armazenam objetos usam um **identificador/referencial para o endereço na memória**. Quando você passa um objeto para uma função ou método, está passando a referência na memória, o que torna o POO extremamente performatico.

#### **Os 4 Pilares da Orientação a Objetos**

```mermaid
quadrantChart
    title Os 4 Pilares da Pogramação Orientada a Objetos
    x-axis "Conceituação e Estrutura" --> "Comportamento & Dinâmica"
    y-axis "Nível Individual" --> "Nível Hierarquico"

    "1. Abstração": [0.25, 0.25]
    "2. Encapsulamento": [0.25, 0.75]
    "3. Herança": [0.75, 0.75]
    "4. Polimorfismo": [0.75, 0.25]
```

1. **Pilar 1: Abstração**

**Definição:** Capacidade de filtar detalhes irrelevantes a focar estritamente nas características e comportamentos essenciais da entidade para o context do software que está sendo construido.
*Exemplo:* Para um sistema bancário, o que importa em um cliente é seu nome, CPF e renda. Sua cor favorita ou altura são abstrações e podem ser descartadas

2. **Pilar 2: Encapsulamento**
**Definição:** Blindagem do estado interno do objeto. Os atributos devem ser protegidos contra acesso ou modificações diretamente do mundo exterior. Alterações no estado só ocorrem através de métodos públicos que validam regras de negócio e mantém invariantes contábeis.

3. **Pilar 3: Herança**
**Definição:** Mecanismo pelo qual uma classe filha (subclasse) herda atributos e comportamentos de uma classe ancestral (superclasse), promovendo o reuso de4 códigos e estabelecendo uma relação do tipo **É UM**
*Exemplo:* Um Cachorro (subclasse) é um mamífero (superclasse) -> porque ele herda características da classe dos Mamíferos

4. **Pilar 4: Polimorfismo**
**Definição:** Princípio que perite que classes filhas diferentes respondem a mesma chamada de método com implementações especializadas e comportamentos distintos. O chamador não precisa saber qual subclasse exata está executando, apenas confia que o método cumpriria o contrato.

#### **Encapsulamento Rigoroso**

Os Modificadores de Visibilidade:

| Modificador | Onde pode ser acessado? | Recomendação de Uso |
| :--- | :--- | :--- |
| **`private`** | **Apenas** dentro da própria classe que o declarou. Subclasses e scripts externos não conseguem ler nem alterar. | **Padrão ouro para atributos.** Garante proteção absoluta de estado e impede efeitos colaterais. |
| **`protected`** | Dentro da própria classe e por quaisquer **subclasses que a herdem (`extends`)**. O mundo exterior continua bloqueado. | Usado quando subclasses precisam ler ou ajustar diretamente um valor compartilhado (ex.: `$saldo` em classes filhas de conta). |
| **`public`** | Acessível livremente por **qualquer parte do sistema**, dentro ou fora da classe. | Usado para os métodos que compõem a **interface pública** do objeto (ações como `sacar()`, `depositar()`, `transferir()`). |

```mermaid
flowchart TD
    subgraph ClassePai ["Classe: ContaBancaria"]
        priv["private: string $segredo<br/>(Apenas ContaBancaria enxerga)"]
        prot["protected: float $saldo<br/>(ContaBancaria e filhas enxergam)"]
        pub["public: function depositar()<br/>(Todo o sistema enxerga)"]
    end

    subgraph ClasseFilha ["Classe: ContaCorrente (extends ContaBancaria)"]
        filhaMetodo["function sacar()<br/>• Acessa $saldo (protected) ✔<br/>• NÃO acessa $segredo ❌"]
    end

    subgraph ScriptExterno ["Arquivo de Rota / Controller Externo"]
        ext["$conta->depositar(100) ✔<br/>$conta->saldo = 500 ❌ (Fatal Error!)"]
    end

    ClassePai -->|"Herança"| ClasseFilha
    ScriptExterno -->|"Interação Pública"| pub

    style priv fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d
    style prot fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#78350f
    style pub fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
```

**Usando Getters and Setters**

Ao Declarar Atributos privados se você deseja manipular esses atributos privados é importante criar os modificadores de Acesso através dos *getters and setters*

ao criar um atributo float `float $saldo`

para modificar os valores do saldo ou ler o saldo é importante criar os métodos públicos

`public function getSaldo()`: permite consultar o valor do saldo

`public function setSaldo()`: permite modificar o valor de saldo

> [!Cuidado]
> **Não Destrua seu encapsulamento**: para tributos que não serão modificados, como CPF por exemplo, não há necessidade de criar um `setCPF`, o CPF de uma pessoa não será modificado ao longo da vida.

**Contructor Property Promotion (Declaração no Construtor)**

No PHP 8.X Podemos utilizar recursos modernos que reduzem o código repetitivo e elevam  a segurança. o uso do `Property Promotion` no construtor é um exemplo, não precisamos declarar os atributos e depois fazer o construtor, basta declarar os atributos diretamente dentro do construtor 

```php
class TitularProperty {
    public function __construct(
        private string $nome,
        private strig $cpf
    ){}
}
//é igual que

class TitularSemProperty {
    private string $nome;
    private string $cpf;

    public function __construct(string $nome, string $cpf){
        $this->nome = $nome;
        $this->cpf  = $cpf;
    }
}
```

#### **Herança, Classes Abstratas e Polimorfismo**

**Classes Abstratas**: Uma classe abstrata é uma superclasse conceitual que **não pode ser instanciada diretamente com `new`**. EEla serve como matriz para que subclasses concretas sejam derivadas.

```php
abstract class ContaBancaria {
    //classes filhas herdam esta propriedade protegida
    protected float $saldo;

    public function __construct(float $saldoInicial =0.0){
        $this->saldo = $saldoInicial;
    }

    public function getSaldo(): float {
        return $this->saldo;
    }

    //método abstrato: Obriga a subclasse a fornecer sua propria implementação
    abstract public function sacar(float $valor): void;
}

//Se um objeto da classe ContaBarncaria tentar ser instanciado vai gerar um erro na compilação
$conta = new ContaBancaria(); //Erro: Cannot instantiate abstract class ContaBancaria
```
**Herança:** É um mecanismo que permite que uma classe (subclasse) herde atributos e métodos de outra classe (superclasse)

```php
class ContaCorrente extends ContaBancaria {
    public function sacar(float $valor): void{
        // Implementa especificamente para Conta Corrente
        $this->saldo -= $valor 2.50; //Taxa de Saque
    }
}

class ContaPoupanca extends ContaBancaria {
    public function sacar(float $valor): void {
        //Implemeta especificamente para Conta Poupança
        $this->saldo -= $valor; // não tem taxa de saque
    }
}


$contaCorrente = new ContaCorrente(1000.00);
$contaPoupanca = new ContaPoupanca(500.00);

$contaCorrente->sacar(100.00); //Deduz R$ 102,50 do saldo
$contaPoupanca->sacar(100.00); //Deduz R$ 100,00 do saldo

$contaCorrente->getSaldo(); // Retorna 897,50
$contaPoupanca->getSaldo(); // Retorna 400,00
```

> Observe que ambas as classes implementam o método `sacar()`de maneira diferente, respeitando as regras negóci9o específicas de cada tipo de conta.

**Polimorfismo:** O método `sacar()` na classe ContaBancaria demonstra o polimorfismo em ação

```mermaid
sequenceDiagram
    autonumber
    participant Cliente as Script / Controller
    participant CC as Conta Origem (ContaCorrente)
    participant CP as Conta Destino (ContaPoupanca)

    Cliente->>CC: transferir(200.00, $CP)
    Note over CC: CC executa seu próprio método sacar():<br/>Valida saldo + limite e cobra taxa de R$ 2,50!
    CC->>CC: sacar(200.00) (Deduz R$ 202,50 do saldo)
    CC->>CP: depositar(200.00)
    Note over CP: CP credita R$ 200,00 no seu saldo
    CC-->>Cliente: Transferência concluída atomicamente!
```

#### **Excessões do Domínio: Tratameto de Erros do Sistema**

Um dos maiores erros cometidos em sistema procedurais é reotrno mágico de valores como `-1`, `false` ou `null` quando uma regra de negócio é violada.

** Para Corrigir esses Erros Mágicos devemos usar `throw Exception`
Se o método retornar `false` quando ocorrer um erro o desenvolvedor não fez o tratamento de erros corretamente. Exemplo: Se o `sacar()` retornar `false` quando não houver saldo, o sistema continuará executando como se o dinheiro tivesse saído causando furos de caixa no sistema. Já quando usamos uma **Excessão de Domínio**, a execução é imterrompida e feito um tratamento usando um bloco `try/catch`.

```mermaid
flowchart TD
    op["Operação: $conta->sacar(5000.00)"] --> check{"Saldo suficiente?"}
    check -- Sim --> ok["Deduz saldo e prossegue normalmente"]
    check -- Não --> erro["throw new SaldoInsuficienteException(...)"]
    
    erro --> intercept["Interrompe execução imediata!"]
    intercept --> catchBlock["try { ... } catch (SaldoInsuficienteException $e) {<br/>    // Captura segura e mensagem amigável para o usuário<br/>}"]

    style ok fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
    style erro fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d
    style catchBlock fill:#e0e7ff,stroke:#4338ca,stroke-width:2px,color:#312e81
```

>[!OBS]
>`try/catch` é o mecanismo de captura de exceções do PHP. Ele permite que você trate erros de forma inteligente, mantendo a integridade do sistema e fornecendo feedback claro ao usuário.

---

### Semana 12 - Arquitetura MVC Artesanal, AutoLoad com Composer e Front Controller
**Tema:** Padrão Arquitetural Model-View-Controller (MVC) com BackEnd Gerenciamento de Dependências com Composer, autoloading PSR-4, Resolução Automatica de NameSpace, Padrão Front Controller, Roteador HTTP Artesanal.
#### **1. O Fim do Codigo Espaguete**
Quando enconrtamos uma pdrão de código desastroso e caótico, sem arquiterua modernas de desenvolvimento, usamos o termo código espaguete. 
Exemplo de Código Espaguete:
```php
<?php
// 1. Múltiplos includes manuais frágeis
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../classes/Produto.php';
require_once __DIR__ . '/../classes/Sessao.php';
require_once __DIR__ . '/../classes/Auditoria.php';
// 2. Mistura de lógica de banco e processamento HTTP
$pdo = Conexao::getInstancia();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $stmt = $pdo->prepare("INSERT INTO produtos (nome) VALUES (?)");
    $stmt->execute([$nome]);
}
$produtos = $pdo->query("SELECT * FROM produtos")->fetchAll();
?>
<!-- 3. HTML misturado com PHP procedural na mesma folha -->
<html>
<body>
    <h1>Catálogo</h1>
    <?php foreach($produtos as $p): ?>
        <p><?= $p['nome'] ?></p>
    <?php endforeach; ?>
</body>
</html>
```

**Os Problemas Criticos do Código Espagute**
1. `Acoplamento Máximo:` Se você mudar o layout visual, corre o risco de quebrar uma query SQL. Se alterar uma coluna no banco, precisa reescrevere o arquivo visual.
2. `Fragilidade de Inclusões (required_once):` Se um arquivo for movido de pasta, todas as chamadas required_once quebram com erros fatais de arquivo não encontrado.
3. `Exposição de Segurança:` Se os arquivos PHP estiverem na raiz acessivel do servidor web, qualquer usúario malicioso pode tentar acessar scripts internos digitando `http://site.com/config/conexao.php`


```mermaid
flowchart TD
    subgraph Caotico ["Código Espaguete Tradicional (Desorganizado)"]
        arq["produtos.php<br/> * Consultas SQL Diretas<br/> * HTML e TAGs CSS<br/>*10 required_once manuais"]
    end
    style Caotico fill:#fee2e2, stroke:#dc2626, stroke-width:2px, color:#7f1d1d
```

#### **A Tríade Model-View-CController (MVC) no BackEnd**

O padrão **MVC (Model-View-Controller)** é a arquitetura de software corporativa mais consagrada da história do desenvolvimento. Seu objetivo é separar as preocupações do sistema em **3 camadas bem definidas**.

1. **Model (Camada de Modelo de Negócio e Dados)**
- **O que faz:** Representa as entidades do mundo real e gerencia a lógica de dados, persistência e regras de negócio.
- **O que sabe:** Sabe como conectar ao banco de dados, executar Prepard Statement, validar as Regras de Negócio.
- **O que nunca faz:** Nunca emite comandos `echo`, nunca gera tags HTML e nunca lê dados da SuperGlobal `$_POST` ou `$_GET`

2. **View (Camada de Vizualização e Apresentação)**
- **O que faz:** Renderiza a interface gráfica do usuário (geralmente HTML, CSS e JSON)
- **O que sabe:** Recebe variáveis simples enviadas pelo Controller e as formata visualmente, aplicando sanitização ativa contra XSS (`htmlspecialchars`)
- **O que nunca faz:** Nunca executa consultas SQL, nunca faz regras de negócio complexas e nunca redireciona requisições via `header()`

3. **Controller (Camada de controle e orquestração)**
- **O que faz:** Atua como maestro da aplicação. Recebe a requisição do usuário, valida as entradas, aciona a camada Model para obter ou persistir informações e seleciona a View corresponde para renderizar a resposta.
- **O que sabe:** Sabe qual Model chamar e qual View dvolver.
- **O que nunca faz:** Não deve conter egras contábeis complexas (elas pertencem ao Model) e não deve escrever HTML diretamente.

```mermaid
flowchart TD

    subgraph MVC ["Padrão Arquitetural MVC (Responsabilidade Única)"]
        controller["Controller<br/>(Maestro do Fluxo)"]
        model["Model<br/>(Regras de Negócio & Banco)"]
        view["View<br/>(Apresentação Visual Limpa)"]

        controller -->|"1. Pede dados"| model
        model -->|"2. Devolve entidades"| controller
        controller -->|"3. Injeta dados"| view
    end

    style controller fill:#e0e7ff,stroke:#4338ca,stroke-width:2px,color:#312e81
    style model fill:#dcfce7,stroke:#15803d,stroke-width:2px,color:#14532d
    style view fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#78350f
```

```mermaid
sequenceDiagram
    autonumber
    actor Cliente as Navegador do Usuário
    participant FC as Front Controller (index.php)
    participant View as View (listar.php)
    participant Router as Roteador HTTP
    participant Ctrl as ProdutoController
    participant Model as Produto (Model)
    participant BD as Banco de Dados (PostgreSQL)

    Cliente->>FC: GET /produtos
    FC->>Router: despachar("GET", "/produtos")
    Router->>Ctrl: executar listar()
    Ctrl->>Model: listarTodos()
    Model->>BD: SELECT * FROM produtos...
    BD-->>Model: Retorna registros relacionais
    Model-->>Ctrl: Retorna array de entidades
    Ctrl->>View: renderizar("produtos/listar", dados)
    View-->>Cliente: Retorna HTML estruturado e sanitizado
```

#### **O Gerenciador Composer e o AutoLad PSR-4**

Imagine um projeto corporativo moderno com mais de 300 classe. Ter que escrever 300 linhas de `required_once` em cada arquivo tornaria o desenvolvimento inviável. É aqui que entra o **composer** e a especificação do **PSR-4**

**O que é o Composer?**

O Composer é o gerenciador de dependências oficiais da linguagem PHP. Ele desempenha duas funções vitais:

1. Baixar bibliotecvas de terceiros a partir do repositório central packagist (como bibliotecas de envio de e-mail, geradores de PDF e Frameworks).
2, Gerar o Autoloader Automático: O composer lê as classe criadas por você no seu projeto sem a necessidade de nenhum `require`

**A Especificação PSR-4 (PP Stardard Recommendation 4)**

A especificação internacional **PSR-4** fala que:

> O namespace de uma classe deve espelhar exatamente a estrutura de diretórios do disco onde o arquivo está gravado.

Exemplo prático:
- Se declararmos o namespace: `namespace App\Controller; class ProdutoController{}`;
- E configuramos no Composer que o prefixo `App\\`  aponta para a pasta `src/`.
- O PHP localiza fisicamente o arquivo em `src/Controllers/ProdutoController.php`

**Configurando o `composer.json`**

```json
{
    "name": "senai/supply-mvc",
    "description": "Sistema de Gestão de Insumos Industriais",
    "type": "project",
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

```mermaid
flowchart LR
    comp["Composer<br/>(composer.json)"] -->|"composer dump-autoload"| auto["vendor/autoload.php"]
    
    codigo["use App\\Models\\Produto;<br/>$p = new Produto();"] -->|"PHP intercepta a chamada"| auto
    auto -->|"Mapeia 'App\\' para 'src/'"| disco["Carrega do disco:<br/>src/Models/Produto.php"]

    style comp fill:#fed7aa,stroke:#ea580c,stroke-width:2px,color:#7c2d12
    style auto fill:#bbf7d0,stroke:#16a34a,stroke-width:2px,color:#14532d
    style disco fill:#e0e7ff,stroke:#4338ca,stroke-width:2px,color:#312e81
```

> [!IMPORTANT]
> **Comando Mandatório de Regeneração:**  
> Sempre que você criar o arquivo `composer.json` ou alterar a estrutura de namespaces, execute no terminal do VS Code:  
> `composer dump-autoload -o`  
> O parâmetro `-o` gera o mapa de classes otimizado para máxima performance.

#### **O Padrão Front Controller e Roteamento HTTP**

Em aplicações PHP procedurais antigas, a URL do navegador correspondia exatamente a um arquivo gravado no disco:
- `http://site.com/contato.php` ➔ Carrega o arquivo `contato.php`.
- `http://site.com/admin/relatorio.php` ➔ Carrega o arquivo `admin/relatorio.php`.

Em arquiteturas corporativas modernas (incluindo **Laravel**, **Symfony** e **Spring Boot**), essa correspondência direta não existe mais. Em vez disso, utilizamos o **Padrão Front Controller**.

```mermaid
flowchart TD
    req1["GET /"] --> fc["Ponto Único de Entrada:<br/>public/index.php"]
    req2["GET /produtos"] --> fc
    req3["POST /produtos/salvar"] --> fc

    fc --> router["Roteador Artesanal<br/>(App\\Core\\Roteador)"]

    router -->|"Combina Rota"| c1["HomeController::index()"]
    router -->|"Combina Rota"| c2["ProdutoController::listar()"]
    router -->|"Combina Rota"| c3["ProdutoController::salvar()"]
    router -.->|"Não encontra"| c4["HTTP 404 Not Found"]

    style fc fill:#fed7aa,stroke:#ea580c,stroke-width:2px,color:#7c2d12
    style router fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
    style c4 fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d
```

**Por que isolar diretóio `public/`?**

Por razões estritas de **Segurança da Informação**:
1. O servidor web aponta sua raiz estritamente para a pasta `public/`.
2. As pastas `src/`, `config/`, `vendor/` e os arquivos `.ini` e `.env` ficam **um nível acima da raiz pública**.
3. Mesmo que um atacante tente digitar diretamente a URL de um arquivo sensível (ex.: `http://site.com/config/database.ini`), o servidor web bloqueia o acesso, pois o arquivo não reside na pasta pública.

---

### Semana 13 - Framework Laravel e Artisan CLI

**Tema:** Introdução ao Framework Laravel, Evolução da Arrquitetura MVC Artesanal para o Ecossistema Laravel, Estrutura Enxuta, Mapeamento de Dirtórios (`app/`, `config/`, `database/`, etc), Gestão de Segurança de Ambientes, Criptografia de Aplicação (APP_KEY) Ferramenta de Linha de Comando Artisan CLI (Command Line Interface), Ciclo de Vida no Framework e Criação da Primeira Aplicação da Primeira Aplicação Laravel

#### **1. A Evolução do MVC**

Ao longo das últimas semanas estudamos a estrutura de projetos em PHP e agora vamos começar com o módulo 3 - Laravel

>Construir o MVC artesanal na semana 12 oi como desmontar e forjar a mão cada engrenagem, pistão e freio de um motor automotivo. Agora que você compreendeu como o montor funciona, não precis mais reinventar a roda em cada nova fase, você já assume a cabine do piloto de formula 1 de útima geração.

**O que é o Framework Laravel**

Criado em 2011 por Taylor Otwell, o *Laravel* é atualmente o frmework backend mais popular e consolidado do mundo. Ele adota o princípio de *Convenção sobre Configuração* e entrega os seguintes conteúdos:
1. **Produtividade Imediata**: Estrutura padronizada onde o desnvolvedor sênior sabe exatamente onde encontrar conrollers, models, rotas e views.
2. **Segurança por padrão (Security by Default)**: Proteção nativa e automática contra XSS, CDRF, SQL Injection, manipulação indevida de cookies e fixação de sessão.
3. **Ferramenta de Linha de Comando (Artisan CLI)**: Automatiza a criação de classes, execução de migrações de banco, limpeza de cache e signósticos.
4. **Comunidade Global e Ecossistema Rico**: Milhares de pacotes prontos para autenticação robusta, mensageria, fila assincronas, geração de APIs Restful e websockets.


 Componente Arquitetural | No Seu MVC Artesanal (Semana 12) | No Framework Laravel (Semana 13+) | Vantagem Competitiva no Mercado |
| :--- | :--- | :--- | :--- |
| **Ponto Único de Entrada** | `public/index.php` | `public/index.php` | Mesma raiz segura: isola todo o código-fonte da web pública. |
| **Autoload de Classes** | `composer.json` (PSR-4: `"App\\": "src/"`) | `composer.json` (PSR-4: `"App\\": "app/"`) | Padrão unificado internacional da PHP-FIG. |
| **Mecanismo de Roteamento** | `App\Core\Roteador` com array interno | `routes/web.php` e `routes/console.php` | Roteamento declarativo com middlewares, parâmetros dinâmicos e grupos de rotas. |
| **Camada de Controle** | `App\Controllers\ProdutoController` | `App\Http\Controllers\AtivoController` | Integração automática com Injeção de Dependências e validação de Form Requests. |
| **Camada de Dados (Model)** | `App\Models\Produto` com PDO manual | `App\Models\Ativo` (*Eloquent ORM*) | Mapeamento Objeto-Relacional avançado com relacionamentos expressivos (`hasMany`, `belongsTo`). |
| **Camada de Visualização** | Scripts PHP nativos com `extract()` | Motor de Templates **Blade** (`.blade.php`) | Sintaxe limpa, herança de layouts, componentes reutilizáveis e escape automático contra XSS. |
| **Isolamento de Credenciais** | `config/database.ini` | Arquivo `.env` (Padrão 12-Factor App) | Paridade entre ambientes (local, homologação e nuvem) com segurança estrita. |

**A Estrutura de Diretórios do Laravel**

Ao criar uma nova aplicação em laravel você se depara com uma árvore de pastas padronizadas onde cada pasta possui uma **responsabilidade única**

```text
senai-asset-manager/
├── app/                  <- O coração da sua lógica de negócios
│   ├── Http/
│   │   └── Controllers/  <- Seus Controllers residem aqui
│   ├── Models/           <- Seus Modelos Eloquent residem aqui
│   └── Providers/        <- Provedores de serviços da aplicação
├── bootstrap/            <- Inicialização do framework
│   ├── app.php           <- Ponto central de configuração de rotas e middlewares
│   └── cache/            <- Caches de inicialização do sistema
├── config/               <- Arquivos de configuração publicáveis (banco, sessão, etc.)
├── database/             <- Engenharia de Banco de Dados
│   ├── factories/        <- Fábricas de dados falsos para testes (Faker)
│   ├── migrations/       <- Controle de versão do esquema do banco de dados
│   └── seeders/          <- Scripts para popular tabelas com dados iniciais
├── public/               <- A ÚNICA PASTA ACESSÍVEL PELO SERVIDOR WEB
│   ├── css/              <- Folhas de estilo compiladas
│   ├── js/               <- Scripts front-end
│   ├── index.php         <- O Front Controller da aplicação
│   └── robots.txt
├── resources/            <- Recursos brutos da interface com o usuário
│   ├── css/              <- Arquivos CSS pré-compilação (Tailwind)
│   ├── js/               <- Arquivos JavaScript pré-compilação
│   └── views/            <- Templates do motor de visualização Blade (.blade.php)
├── routes/               <- Mapeamento de rotas do sistema
│   ├── console.php       <- Comandos de terminal customizados baseados em Closure
│   └── web.php           <- Rotas HTTP para navegadores (com cookies e sessões)
├── storage/              <- Arquivos gerados em tempo de execução
│   ├── app/              <- Uploads e arquivos gerados pelo sistema
│   ├── framework/        <- Sessões de arquivo, views compiladas e caches
│   └── logs/             <- Logs cronológicos de erro e auditoria (laravel.log)
├── tests/                <- Testes automatizados unitários e de integração
├── .env                  <- ARQUIVO CONFIDENCIAL de variáveis de ambiente
├── .env.example          <- Modelo público de variáveis para a equipe
├── .gitignore            <- Impede o vazamento de segredos para o Git e GitHub
├── artisan               <- O executável da CLI Artisan
└── composer.json         <- Manifesto de dependências e autoload PSR-4
```

>[!Cuidado]
>Apenas a pasta `public/` deve ser apontada pelo servidor web
>Nunca aponte o servidor web para a raiz do projeto! Se fizer isso qualquer visitante poderá navegar até `http://seusite.com/.env` e baixar todas as senhas do banco de dados e chaves de API da empresa.

**Segurança dos Ambientes: O Arquivo `.env`e a `APP_KEY`**

Em sistemas corporativos, uma aplicação passa por múltiplos ambientes ao longo do seu ciclo de vida:
- **Ambiente local**: Na sua máquina de trabalho, com exibição detalhada de erros o banco de dados local.
- **Ambiente e Homologação**: Serrvidor onde a equipe de quallidade (QA) testa a aplicação em condições similares à reaalidade.
- **Ambiente de Produção**: O servidor na nuvem onde os clientes e operadores reais (usuários) utilizam o sistema. Nesse ambiente, `APP_DEBUG` deve ser `false` para não expor senhas ou estruturas internas em telas de erro.

>[!Observação]
>`.env` ou database `database.ini`: são arquivos para armazenamento de informações/dados sensíveis da aplicação.
>`.gitignore`: nesse arquivo são colocados os nomes dosa arquivos e pastas que não devem ser versionados (não são expostos no git ou github)

1. **O Padrão de Segurança `12-Factor`e o arquivo `.env`**

Em vez de alterar senhas dentro do código PHP a cada eplot, o Laravel utiliza o padrão internacional de isolar as variáveis que mudam de ambiente em um arquivo de texto simples chamado `.env` (*Enviroments Variables*)

2. **A Chave de Segurança `APP_KEY`**

A `APP_KEY` é uma sequencia criptografada aleatória de 32 bytes codificada em Base64 gerada automaticamente pelo Lravel como padrão de segurança para qualquer aplicação.

>[!Observação]
>Se a `APP_KEY` estiver vazia, o Laravel recusará a execução exibindo um erro na tela *No Application encyption key has been specified*
>Se ocorrer s troca da `APP_KEY` em um sistema em produção *todas as sessões ativas cairão e os dados cifrados com a chave antiga se tornarão inválidos e irrecuperáveis*

```mermaid
flowchart TD
    key["APP_KEY (32 bytes aleatórios)<br/>Guardada com exclusividade no .env"]
    
    key --> op1["Criptografia de Cookies de Sessão<br/>(Impede adulteração no navegador)"]
    key --> op2["Criptografia de Senhas e Tokens<br/>(Algoritmo AES-256-CBC)"]
    key --> op3["Assinatura de URLs Temporárias<br/>(Links de recuperação de senha seguros)"]

    style key fill:#fecaca,stroke:#dc2626,stroke-width:2px,color:#7f1d1d
    style op1 fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
    style op2 fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
    style op3 fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
```

3. **O Papel do `.env.example`**

Como o arquivo `.env` estava listado no  `.gitignore`e nunca vai para o GitHub, como um colega de equipe sabe quais variáveis ele precisa configurar ao clonar o repositório? Através do arquivo `.env.example`, ele serve como um template documentado contendo as mesmas chaves do `.env, porém com valores fictícios ou vazios.

#### **2. O Artisan CLI: O poder da linha de Comando**

O **Artisan** é a interface de linha de comando (Command-Line-Interface) nativa do Laravel. Ele é executado a partir do arquivo executável `artisan` localizado na raiz do projeto 

```bash
php artisan [comando] [argumentos] [opções]
```

**Principais Comando do Artisan para a Rotina de Desenvolvimento**

1. `php artisan serve`
Inicializa o servidor HTTP local embutido de desenvolvimento, escutando por padrão em `http://127.0.0.1:8000`. É muito superior ao `php -S localhost:8000 -t public` tradicional porque já configura automaticamente o roteamento de assets estáticos e tratamento de reescrita de URL.
- Para mudar a porta: `php artisan serve --port=8080`

2. `php artisan key:generate`
Gera uma chave criptográfica segura de 256 bits através de gerador de números pseudoaleatórios criptograficamente seguros e grava diretamente na variável `APP_KEY` do seu arquivo `.env`.

3. `php artisan about`
Introduzido nas versões modernas do Laravel, este comando faz uma varredura completa da saúde do ecossistema e imprime uma tabela no terminal com:
- Versão do PHP e extensões carregadas.
- Versão do Laravel instalada.
- Status do ambiente (`local`, `production`).
- Status do modo de depuração (`Debug Mode: ENABLED/DISABLED`).
- Drivers ativos de Banco de Dados, Cache, Sessão e Filas.

4. `php artisan list`
Exibe o catálogo completo de comandos disponíveis na aplicação, agrupados por categorias (`make:`, `migrate:`, `route:`, `db:`, `config:`).

5. `php artisan make:controller NomeDoController`
Gera automaticamente um novo arquivo de classe Controller já configurado com o namespace correto (`App\Http\Controllers`), herança da classe base e declarações estritas, eliminando erros manuais de digitação.

6. `php artisan make:model NomeDoModel`
Gera automaticamente a classe de modelo Eloquent sob a pasta `App\Models`.

7. `php artisan route:list`
Gera uma tabela formatada no terminal listando todas as rotas registradas na aplicação, incluindo os verbos HTTP correspondentes (GET, POST), URIs, nomes de rota e a respectiva ação no Controller.

8. `php artisan tinker`
Abre um terminal interativo (*REPL - Read-Eval-Print Loop*) baseado no PsySH. Permite testar comandos PHP, instanciar models, consultar bancos de dados e verificar configurações diretamente pela linha de comando com toda a aplicação Laravel inicializada em memória!


```mermaid
mindmap
  root((Artisan CLI))
    Diagnóstico e Servidor
      php artisan serve
      php artisan about
      php artisan list
    Geração de Código
      php artisan make:controller
      php artisan make:model
      php artisan make:migration
    Segurança e Manutenção
      php artisan key:generate
      php artisan cache:clear
      php artisan optimize:clear
    Exploração Interativa
      php artisan tinker
      php artisan route:list
```

---

### Semana 14 - Rotas HTTP, Controllers de Recursos e Injeção de Dependência no Laravel

**Tema:** Roteamento HTTP, Arquitetura RestFul e Verbos HTTP (GET, POST, PUT, PATCH, DELETE), Parâmetro de Rotas, Rotas Nomeadas, COntrollers de Recursos (CRUD Padronizado), Injeção de Dependência via Service Container, Method Spooting, Proteção contra Ataque @CSRF e Inspeção de Rotas.

#### **1. O Protocolo HTTP no Laravel**

Nas aplicações web legadas ou amadoras, é comum encontrar estruturas de URLs desorganizadas e perigosas que violam as boas práticas de engenharia de software e da segurança da informação. Observe este exemplo de código inseguro:

```html
<!-- Exemplo Legado Vulnerável: Ações destrutivas executadas via GET -->
<a href="excluir_cliente.php?id=10">Excluir Cliente</a>
```

Este tipo de código pode gerar uma ação destrutiva ao usar o código de mapeamento com o **GET**, a aplicação fica exposta a desastres silenciosos:
1. **Robôs de Busca e Indexadores (*Web Crawlers*)**: Robôs como Googlebot ou inexadores vasculham links `<a>` das páginas. Se encontram o link de exclusão, eles seguirão a URL e **Apagarão todos os registros do banco e dados automaticamente**.
2. **Pre-Carregamento do Navegador**: Navegadores modernos tentam acelerar a navegação fazendo requisições em segundo plano para links visíveis na tela. Se o link de deletar estiver lá, a conta do cliene será excluida antes mesmo de o usuário clicar para deletar.
3. **Histórico e Compartilhamento**: URLs GET com parâmetros destrutivos ficam salvas no histórico do navegador, em favoritos e em logs de servidorres proxy, podendo der acessadas indevidamente.

```mermaid
flowchart LR
    subgraph Inseguro ["Abordagem Legada (Insegura e Caótica)"]
        l1["GET /listar_clientes.php"]
        l2["GET /cadastrar_cliente.php"]
        l3["POST /salvar_cliente.php"]
        l4["GET /editar_cliente.php?id=10"]
        l5["GET /deletar_cliente.php?id=10 (Perigo!)"]
    end

    subgraph RESTful ["Arquitetura RESTful no Laravel 11 (Padronizada)"]
        r1["GET /clientes (Listar)"]
        r2["POST /clientes (Criar)"]
        r3["GET /clientes/{id} (Detalhar)"]
        r4["PUT /clientes/{id} (Atualizar)"]
        r5["DELETE /clientes/{id} (Excluir Seguro)"]
    end

    style Inseguro fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d
    style RESTful fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
```

**A Mudança na Filosofia da Arquitetura REST(*Repesentation State Transfer*) no Laravel**

Na Arquitetura RestFul adotada pelo Laravel:
- A **URI** (o endereço) representa o **recurso** no plural: `/clientes`, `/ativos`, `/pecas`.
- O **Verbo HTTP** indica a **ação** que deseja excluir completamene diferntes e seguros dependendo do método HTTP enviado pelo cliente.

```html
@delete
<a href="/clientes/10">Excluir Cliente</a>
```

**A Matriz d Verbos HTTP no Laravel**

O protocolo HTTP/1.1 define verbos com semânticas bem delineadas que o Laravel implementa de forma declarativa e expressiva:

| Verbo HTTP | Intenção de Engenharia | É Seguro? | É Idempotente? | Uso Típico no Laravel |
| :---: | :--- | :---: | :---: | :--- |
| **GET** | Recuperar dados sem causar efeitos colaterais no servidor. | **Sim** | **Sim** | Exibir telas, consultar listagens e buscar detalhes. |
| **POST** | Criar um novo recurso subordinado no servidor. | **Não** | **Não** | Submeter formulários de cadastro e criar registros. |
| **PUT** | Substituir integralmente um recurso existente no servidor. | **Não** | **Sim** | Atualizar todos os dados cadastrais de um cliente. |
| **PATCH** | Modificar parcialmente campos específicos de um recurso. | **Não** | **Não** | Alterar apenas o status de um cliente (ex.: ATIVO para INATIVO). |
| **DELETE** | Remover ou inativar permanentemente o recurso especificado. | **Não** | **Sim** | Excluir um cliente ou contrato de manutenção. |

***Conceito de Idempotente***

> Uma requisição é dita *idempotente* quando executada uma única vez ou dez vezes consecutivas e resultar exatamnte na mesma resposta pelo servidor

> `DELETE /clientes/10`é idempotente (após a primeira exlusão, não tem mais o que excluir), posso executar várias vezes e o resultado é sempre o mesmo

> `POST /clientes` não é idempotente (se você clicar 10 vezes cada vez irá criar um novo cliente no sistema), a não ser, que exista uma trava no sistema, para evitar criar clientes duplicados.

#### **2. Controllers de Recursos**

Em aplicaçõpes corporativas ou moderna, praticamemte todas as entidades de negócio necessitam das mesmas operações fundamentais -> CRUD (**Listar, Exibir, Detalhar, Criar, Editar, Atualizar e Excluir**)

```mermaid
sequenceDiagram
    autonumber
    actor Navegador as Navegador Web
    participant Router as routes/web.php
    participant Ctrl as ClienteController
    participant View as Blade / Resposta

    Note over Router: Route::resource('clientes', ClienteController::class);

    Navegador->>Router: GET /clientes
    Router->>Ctrl: index()
    Ctrl-->>View: Renderiza listagem completa

    Navegador->>Router: GET /clientes/create
    Router->>Ctrl: create()
    Ctrl-->>View: Renderiza formulário em branco

    Navegador->>Router: POST /clientes
    Router->>Ctrl: store(Request $request)
    Ctrl-->>View: Persiste e redireciona (302)

    Navegador->>Router: GET /clientes/{id}
    Router->>Ctrl: show($id)
    Ctrl-->>View: Renderiza detalhes do parceiro

    Navegador->>Router: GET /clientes/{id}/edit
    Router->>Ctrl: edit($id)
    Ctrl-->>View: Renderiza formulário pré-preenchido

    Navegador->>Router: PUT /clientes/{id}
    Router->>Ctrl: update(Request $request, $id)
    Ctrl-->>View: Atualiza e redireciona (302)

    Navegador->>Router: DELETE /clientes/{id}
    Router->>Ctrl: destroy($id)
    Ctrl-->>View: Remove e redireciona (302)
```
**Geração via Artisan CLI do Controller**

```bash
php artisan make:controller ClienteController --resource
```
o comando acima cria o arquivo `app/Hp/Controllers/ClienteController.php` já com as 7 assinaturas de métodos prontas para implementação

**Mapeamento de Rotas Únicas**

//routes/web.php
`Route::resource("clientes", ClientesController::class);`

ao usar esse código é criado todas as rotas de navegação para os métodos do controller

**Inspeção de Rotas no Terminal**

```bash 
php artisan route:list
```

```text
  GET|HEAD        clientes ................... clientes.index › ClienteController@index
  POST            clientes ................... clientes.store › ClienteController@store
  GET|HEAD        clientes/create ............ clientes.create › ClienteController@create
  GET|HEAD        clientes/{cliente} ......... clientes.show › ClienteController@show
  PUT|PATCH       clientes/{cliente} ......... clientes.update › ClienteController@update
  DELETE          clientes/{cliente} ......... clientes.destroy › ClienteController@destroy
  GET|HEAD        clientes/{cliente}/edit .... clientes.edit › ClienteController@edit
```

**Leitura de Informações das Páginas**

No PHP procedural, acessa-se dados brutos através de superglobais inseguras: `$_POST["name"]` ou `$_GET["name"]`. No Laravel essa abordagem é expressament proibida. Em vez disso, usamos o **Service Container** do framework através da **injeção de dependências do tipo**

**Demostração de um Exemplo Práico**

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

final class ClienteController extends Controller {
    /**
     * Salva o novo cliente injetando a requisicao HTTP com tipagem estrita.
     */
    public function store(Request $request): RedirectResponse {
        // 1. Validacao rapida de integridade
        $validados = $request->validate([
            'razao_social' => 'required|min:3',
            'cnpj'         => 'required'
        ]);

        // 2. Extracao segura de campos
        $razaoSocial = (string)$request->input('razao_social');
        $cnpj = (string)$request->input('cnpj');

        Cliente::create($validados); //Insere os dados no banco

        // 3. Verificacao de presenca de dados
        if ($request->has('email')) {
            $email = (string)$request->input('email');
        }

        return redirect()->route('clientes.index');
    }
}
```

> Basta declarar o parâmetro `Request $request`na assinatura  do método do Controller. O Laravel inspeciona a assinatura via *Preflection API*, instancia o objeto com os dados da requisição e entrega pronto para uso.


#### **3. Roteamento Declarativo e Parâmetros no Laravel**

Nunca digite URLs (rotas) diretamente no HTMl, como `<a href="/clientes/10/editar">`. Se o time de produção/desenvolvimente decidir renomear a rota para `/cliente/10/modificar`, será necessário altrar centenas de arquivos manualmente. Para evitar essa situação nós criamos no arquivo `route/web.php` as **Rotas Nomeadas*. Com isso, atribuimos apelidos únicos à rota  usamos o super global `route()`: para declarar essas rotas nos arquivos html.

**Exemplo**:
```php
//Definição de rotas no routes/web.php
Route::get("/clientes/{id}/editar", [ClientesController::class],"edit") -> name("clientes.edit");

//Utilizamos no tempalte Blade<VIew HTML> ou no Controller:
//Gerando automaticamente a rota : http://seuEndereco:Porta/clientes/10/editar
$url = route("clientes.edit", ["id" => 10]);
```

#### **4. Segurança em Formulários: Proteção CSRF e Método Spoofing**

**Proteção contra **Cross-Site Request Forgery** (`@csrf`)

O ataque CSRF ocorre quando um site malicioso força o navegador de um usuário autenticado a enviar comndos indesejados para a sua aplicação sem o consentimentoo dele. O laravel neutraliza esse ataque generendo um token criptografadao único por sessão. Todo formulário POST, PuT ou DELETE deve incçluir o diretiva no Blade

```html
<form action="{{'clientes.store'}}" method="POST">
    @csrf
    <!-- O Blade gera -->
     <input type="hidden" name="_token" value="dfrefg...">
</form>
```

>[OBS!!!]
>Se você esquecer a diretiva @csrf em um formulário POST, o laravel interceptara a requisição e abordará imediatamnte com o erro de segurança **HTTP 419 - PAGE EXPIRED**!

**Simulação de Métodos HTTP (Method Spoofing com `@method`):**

A especificações do HTML5 possui limitações históricas conhecidas em formulários: **HTML suportam nativamente apenas os métodos `GET` e `POST` no atributo `method="..."`**

Como enviar requisições `PUT`para atualizar ou delete para excluir dados através de formulários web padrão?

O Laravael resolve isso através da técnica de **Method Spoofing**: definindo o fomrulário com `method="POST"` e injetando o campo oculto `_method` através da diretiva Blade `@method("VERBO")`:

**Exemplos de aplicação:**

Formulário de Atualização (PUT):
```blade
<form action="{{ route('clientes.update', $cliente['id']) }}" method="POST">
    @csrf
    @method('PUT')
    <!-- O Blade gera: <input type="hidden" name="_method" value="PUT"> -->
    <button type="submit">Salvar Alterações</button>
</form>
```

Botão de Exclusão Destrutiva (DELETE):
```blade
<form action="{{ route('clientes.destroy', $cliente['id']) }}" method="POST" onsubmit="return confirm('Confirmar exclusão?');">
    @csrf
    @method('DELETE')
    <button type="submit" style="color:red;">Excluir Parceiro</button>
</form>
```

---

### Semana 15 - Motor de Templates `Blade`, Herança de Layouts e Componentes do Laravel

**Tema**: O Template Blade, Compilaçõ de Cache de Views, Interpolação de Dados, Proteção contra XSS, Diretivas Condicionais e de Fluxo, Laços de Repetição e Iteração. Herança de Layouts Mestres.

#### **1. A Camada de Visualização Blade**

Nas semanas anteriores construimos as aplicações do Laravel utilizando as seguintes bases:
- Semana 13: Dominamo a insfraestrutura do Laravel, o ambiente enxuto, o arquivo .env e os comandos do Artisan CLI.
- Semana 14: Exploramos o roteamento RESTful, verbos HTTP (GET, POST, PUT, DELETE), parâmetros e Resource Controllers.

Nesta semana iremos estudar a interface visual da aplicação e a diferença entre PHP Vanila e o PHP Laravel neste quesito.

**Exemplo de uso daa Camada de Visualização no PHPP Vanilla**

```php
<!-- ARQUIVO LEGADO: lista_ordens.php (O PESADELO DA MANUTENÇÃO) -->
<!DOCTYPE html>
<html>
<head><title>Sistema de Manutenção</title></head>
<body>
    <header><h1>SENAI Manutenção</h1><nav>Menu...</nav></header>
    <?php
    // Mistura de lógica de banco e HTML solto
    $ordens = $pdo->query("SELECT * FROM ordens")->fetchAll();
    foreach ($ordens as $o) {
        // Vulnerabilidade Crítica de XSS: Sem sanitização na saída
        echo "<div>" . $o['titulo'] . " - " . $o['responsavel'] . "</div>";
    }
    ?>
    <footer>SENAI 2026</footer>
</body>
</html>
```

**Os Problemas da Abordagem PHP Vanilla**:

1. **Duplicidade de Códigos**: Se a aplicação possuir 30 telas as tags `<DOCTYPE html>` `<head>` e outras tags como menus, rodapés e cabeçalhos deverão ser copiadas e coladas as 30 vezes. Se o logo da empresa mudar, por exemplo, o desenvolvedor terá que editar 30 vezes os arquivos manualmente.
2. **Vulnerabilidade e Ataques XSS**: Ao utilizarmos `echo $variavel` sem `htmlspecialchars()`, qualquer script malicioso pode ser gravado no banco de dados (ex: `<script>RoubarCookies</script>`) e será executado silenciosamente no navegador do usuário.
3. **Acoplamento Extremo:** A lógica de decisão de apresentação fica misturada com HTML bruto, inviabilizando testes e colaboração entre equipes de Back-End e Front-End.

```mermaid
flowchart TD
    subgraph Caotico ["Abordagem Legada (Insegura e Repetitiva)"]
        arq1["ordem_criar.php<br/>• Repete cabeçalho e menu<br/>• echo sem escape<br/>• Sem componentes"]
        arq2["ordem_listar.php<br/>• Repete cabeçalho e menu<br/>• if/else procedural<br/>• HTML duplicado"]
        arq3["equipamento_listar.php<br/>• Repete cabeçalho e menu<br/>• Risco de XSS<br/>• Zero modularidade"]
    end

    subgraph Blade ["Arquitetura Blade no Laravel 11 (Modular e Segura)"]
        layout["Layout Mestre Compartilhado<br/>(resources/views/layouts/app.blade.php)"]
        comp["Componentes Reutilizáveis<br/>(<x-card-kpi>, <x-badge-status>, <x-alert>)"]
        views["Views Filhas Leves<br/>(Apenas o conteúdo específico com @extends)"]

        layout --> views
        comp --> views
    end

    style Caotico fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d
    style Blade fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
```

---

## 2. ANATOMIA E CICLO DE COMPILAÇÃO DO BLADE

O **Blade** é o motor de templates nativo e exclusivo do framework Laravel. Diferente de outros motores de template (como o Smarty ou o Twig), o Blade **não impede você de usar código PHP puro se necessário**, mas oferece uma sintaxe expressiva, limpa e extremamente produtiva.

### Como o Blade Funciona por Baixo do Capô?
1. Todas as views Blade possuem a extensão composta `.blade.php`.
2. Quando o Controller executa `return view('ordens.index')`, o Laravel lê o arquivo `resources/views/ordens/index.blade.php`.
3. O Blade compila as diretivas (`@if`, `@forelse`, `{{ }}`) convertendo-as em **código PHP puro e otimizado**.
4. O resultado compilado é gravado em cache no disco em `storage/framework/views/`.
5. Nas requisições seguintes, o Laravel verifica se o arquivo original foi modificado: se não foi, ele executa o cache compilado diretamente, entregando **performance máxima e zero sobrecarga de processamento**.

```mermaid
sequenceDiagram
    autonumber
    actor Cliente as Navegador Web
    participant Router as Roteador (routes/web.php)
    participant Ctrl as OrdemServicoController
    participant Engine as Blade Compiler
    participant Cache as storage/framework/views
    participant Model as Model (OrdemServico)

    Cliente->>Router: GET /ordens
    Router->>Ctrl: index()
    Ctrl->>Model: buscarTodas()
    Model-->>Ctrl: Coleção de Ordens
    Ctrl->>Engine: view('ordens.index', dados)
    alt Cache não existe ou arquivo foi alterado
        Engine->>Engine: Compila diretivas Blade para PHP puro
        Engine->>Cache: Salva arquivo compilado (.php)
    end
    Cache-->>Cliente: Retorna HTML estruturado, sanitizado e rápido
```

> [!TIP]
> **Comandos Artisan Essenciais para o Blade:**  
> - `php artisan view:clear` ➔ Limpa todo o cache de views compiladas (essencial durante depuração de layouts).  
> - `php artisan view:cache` ➔ Pré-compila todas as views da aplicação de uma só vez (recomendado ao realizar deploy em produção).

---

## 3. SINTAXE DE INTERPOLAÇÃO E DEFESA ATIVA CONTRA XSS

### 1. Interpolação Segura com Escape Automático (`{{ }}`):
A sintaxe `{{ $variavel }}` é a forma padrão de exibir dados no Blade.  
O Blade envolve internamente a variável com a função nativa `htmlspecialchars($variavel, ENT_QUOTES, 'UTF-8', true)`.

```blade
<!-- Exemplo de Entrada Maliciosa digitada por um usuário em um formulário: -->
@php
    $descricaoSensor = "<script>alert('Vulnerabilidade XSS!');</script>";
@endphp

<!-- Como você escreve no Blade: -->
<p>{{ $descricaoSensor }}</p>

<!-- O que o Blade gera no HTML compilado: -->
<!-- &lt;script&gt;alert('Vulnerabilidade XSS!');&lt;/script&gt; -->
```
*Resultado no navegador:* O texto é impresso como caracteres visíveis normais e o script **nunca é executado**. A aplicação está blindada por padrão!

### 2. Saída Bruta sem Escape (`{!! !!}`):
Quando você possui conteúdo HTML legítimo gerado pelo próprio sistema (como ícones SVG seguros ou texto formatado por um editor confiável com purificação prévia), utiliza-se `{!! $htmlSeguro !!}`.

> [!CAUTION]
> **Regra de Segurança Inegociável (OWASP Top 10 / AppSec):**  
> **Nunca** utilize `{!! !!}` para renderizar dados enviados pelo usuário via formulários, parâmetros de URL ou bancos de dados não sanitizados. Se fizer isso, sua aplicação estará diretamente vulnerável a **Stored XSS**!

---

## 4. DIRETIVAS DE FLUXO, CONDIÇÕES E LAÇOS OTIMIZADOS

O Blade substitui a sintaxe verbosa do PHP tradicional (`<?php if(...): ?>`) por diretivas elegantes iniciadas por `@`.

### 1. Condicionais: `@if`, `@unless`, `@isset`, `@empty` e `@switch`
```blade
{{-- 1. Condicional clássica --}}
@if($ordem->status === 'CRITICA')
    <span class="alerta-vermelho">Risco de Parada de Linha!</span>
@elseif($ordem->status === 'ALERTA')
    <span class="alerta-amarelo">Atenção Técnica</span>
@else
    <span class="alerta-verde">Operação Estável</span>
@endif

{{-- 2. @unless: Executa somente se a condição for FALSA (o inverso do if) --}}
@unless($ordem->isConcluida())
    <button>Finalizar Ordem de Serviço</button>
@endunless

{{-- 3. @isset e @empty --}}
@isset($ordem->tecnico_responsavel)
    <p>Responsável Técnico: {{ $ordem->tecnico_responsavel }}</p>
@endisset
```

### 2. O Laço Supremo: `@forelse ... @empty ... @endforelse`
Em aplicações profissionais, é um erro exibir uma tabela vazia sem aviso ao usuário. Em vez de escrever um `@if(count($lista) > 0)` seguido de `@foreach`, o Blade entrega o `@forelse`:

```blade
@forelse($ordens as $ordem)
    <div class="linha-ordem">
        <strong>#{{ $loop->iteration }}</strong> - {{ $ordem->titulo }}
    </div>
@empty
    <div class="alerta-vazio">
        Nenhuma ordem de serviço pendente para esta máquina.
    </div>
@endforelse
```

### 3. A Variável Mágica de Iteração: `$loop`
Dentro de qualquer laço `@foreach` ou `@forelse`, o Blade disponibiliza automaticamente o objeto `$loop`, repleto de propriedades úteis:

| Propriedade de `$loop` | Tipo de Retorno | Finalidade Prática no Back-End |
| :--- | :---: | :--- |
| `$loop->index` | `int` | Índice numérico baseado em 0 (0, 1, 2...). |
| `$loop->iteration` | `int` | Contagem ordinal legível baseada em 1 (1, 2, 3...). |
| `$loop->first` | `bool` | Retorna `true` se for a primeira iteração do laço. |
| `$loop->last` | `bool` | Retorna `true` se for a última iteração do laço. |
| `$loop->even` | `bool` | Retorna `true` em iterações pares (ideal para efeito zebra em tabelas). |
| `$loop->odd` | `bool` | Retorna `true` em iterações ímpares. |
| `$loop->count` | `int` | Quantidade total de itens sendo iterados na coleção. |

---

## 5. HERANÇA DE LAYOUTS E COMPONENTES BLADE MODERNOS

```mermaid
flowchart TD
    mestre["Layout Mestre: layouts/app.blade.php<br/>• Estrutura HTML5 global<br/>• Barra de navegação e rodapé<br/>• @yield('titulo') e @yield('conteudo')<br/>• @stack('scripts')"]

    v1["View Filha: ordens/index.blade.php<br/>• @extends('layouts.app')<br/>• @section('conteudo')<br/>• Consome <x-card-kpi>"]
    v2["View Filha: equipamentos/index.blade.php<br/>• @extends('layouts.app')<br/>• @section('conteudo')<br/>• Consome <x-badge-status>"]

    mestre --> v1
    mestre --> v2

    style mestre fill:#fed7aa,stroke:#ea580c,stroke-width:2px,color:#7c2d12
    style v1 fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
    style v2 fill:#dbeafe,stroke:#2563eb,stroke-width:2px,color:#1e40af
```

### 1. Herança Clássica com `@extends`, `@section` e `@yield`:
- **`@yield('nome_secao')`**: Define um ponto de inserção no layout mestre.
- **`@extends('layouts.app')`**: Informa que a view filha herda toda a estrutura do layout mestre.
- **`@section('nome_secao') ... @endsection`**: Injeta o bloco de conteúdo correspondente no `@yield`.

### 2. Componentes Blade Modernos (`<x-...>`):
Arquiteturas de software modernas priorizam componentes isolados com escopo próprio.  
Qualquer arquivo criado em `resources/views/components/nome-componente.blade.php` pode ser consumido como uma tag HTML personalizada: `<x-nome-componente />`.

- **Passagem de Propriedades:** `@props(['titulo', 'valor', 'cor' => '#38bdf8'])`.
- **Slots Padrão:** O corpo interno da tag (`{{ $slot }}`).
- **Slots Nomeados:** Blocos estruturados com `<x-slot:cabecalho>...</x-slot:cabecalho>`.


---