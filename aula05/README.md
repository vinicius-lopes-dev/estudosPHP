# Lista de Exercícios Nivelados — Laços `for` e `foreach` em PHP Básico (Aula 05)

Série de **16 exercícios progressivos + 4 exercícios bônus + 1 desafio final** que praticam os laços **`for`** e **`foreach`**, elaborada apenas com recursos vistos até a aula 05:
- **Permitido:** tudo das aulas 02 a 04 (variáveis, operadores, `echo`, interpolação, concatenação, arrays indexados, associativos e multidimensionais, `count()`, `print_r()`, `readline()`, `trim()`, comparação, `&&`, `||`, `!`, `if / else if / else`, ternário e `while`) **mais**:
  - o laço **`for`**: contador, condição e incremento na mesma linha (`for ($i = 1; $i <= 10; $i++)`), contando de 2 em 2 (`$i += 2`) ou de trás para frente (`$i--`);
  - o laço **`foreach`**: só o valor (`foreach ($nomes as $nome)`) ou chave e valor (`foreach ($pessoas as $nome => $cpf)`);
  - acrescentar itens num array: no fim (`$nomes[] = 'Eduardo';`) ou numa chave escolhida (`$pessoas[$nome] = $cpf;`).
- **Sem uso de:** `do...while`, `break`, `continue`, `switch`, `match`, funções criadas por você (`function`) e funções prontas de array como `max()`, `min()`, `array_sum()` e `sort()`.

## Como usar

- Resolva cada exercício diretamente nos arquivos `ex01.php` até `ex21.php`.
- Para executar um exercício no terminal:
  ```bash
  php aula05/ex01.php
  ```
- Os exercícios 04 e 13 usam `readline()`: digite os valores no terminal.
- Os exercícios 06 e 07 **começam com um erro de propósito**: rode antes de corrigir.
- Os exercícios 16 e 20 usam **um `for` dentro do outro**. O enunciado explica como funciona.
- **Travou num laço infinito?** Aperte **Ctrl + C** para parar o programa.
- As sugestões de resolução estão na pasta `aula05/gabarito/`. Tente resolver antes de olhar!

## Mapa dos Exercícios

| # | Arquivo | Nível | Tema |
|---|---|---|---|
| 01 | `ex01.php` | Nível 1 — Iniciante | Primeiro `for`: Contando de 1 a 10 |
| 02 | `ex02.php` | Nível 1 — Iniciante | De 2 em 2 |
| 03 | `ex03.php` | Nível 1 — Iniciante | Contagem Regressiva com `for` |
| 04 | `ex04.php` | Nível 1 — Iniciante | A Tabuada de Qualquer Número |
| 05 | `ex05.php` | Nível 1 — Iniciante | Primeiro `foreach`: Cada Fruta |
| 06 | `ex06.php` | Nível 2 — Básico | Caça ao Erro: O Ponto e Vírgula Fantasma |
| 07 | `ex07.php` | Nível 2 — Básico | Caça ao Erro: Cadê o John? |
| 08 | `ex08.php` | Nível 2 — Básico | Soma e Média das Notas |
| 09 | `ex09.php` | Nível 2 — Básico | Quem Tem Qual CPF? |
| 10 | `ex10.php` | Nível 2 — Básico | O Pódio da Corrida |
| 11 | `ex11.php` | Nível 3 — Intermediário | O Estoque da Papelaria |
| 12 | `ex12.php` | Nível 3 — Intermediário | O Melhor da Turma |
| 13 | `ex13.php` | Nível 3 — Intermediário | Cadastro pelo Terminal |
| 14 | `ex14.php` | Nível 3 — Intermediário | O Pedido da Lanchonete |
| 15 | `ex15.php` | Nível 4 — Desafio | O Boletim Completo |
| 16 | `ex16.php` | Nível 4 — Desafio | Todas as Tabuadas: Um `for` Dentro do Outro |

## Exercícios Bônus

| # | Arquivo | Nível | Tema |
|---|---|---|---|
| 17 | `ex17.php` | Bônus — Iniciante | Os Quadrados |
| 18 | `ex18.php` | Bônus — Básico | A Playlist de Trás para Frente |
| 19 | `ex19.php` | Bônus — Intermediário | A Apuração da Votação |
| 20 | `ex20.php` | Bônus — Desafio | Os Números Primos |

## Desafio Final

| # | Arquivo | Nível | Tema |
|---|---|---|---|
| 21 | `ex21.php` | Nível 4 — Desafio | O Fechamento do Caixa (junta arrays, condicionais, ternário, `for` e `foreach`) |
