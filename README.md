# Sistema de Lanchonete

Trabalho final da disciplina. É um sistema simples de pedidos de uma lanchonete, feito em PHP com orientação a objetos e executado pelo terminal.

Feito por: Viktor e Jonath

## O que o sistema faz

- Mostra o cardápio
- Cria um pedido para um cliente e adiciona itens
- Paga o pedido (Pix, Cartão ou Dinheiro)
- Muda o status do pedido: Criado, Em preparo, Saiu para entrega e Entregue
- Cancela pedidos
- Lista os pedidos

## O que precisa para rodar

- PHP 8.1 ou mais novo

Para ver se o PHP está instalado, digite no terminal:

```
php -v
```

## Como rodar

1. Abra a pasta do projeto no terminal
2. Digite:

```
php index.php
```

3. Escolha uma opção do menu digitando o número e apertando Enter
4. Para sair, digite `0`

## Menu

| Número | O que faz |
|---|---|
| 1 | Ver cardápio |
| 2 | Fazer pedido |
| 3 | Pagar pedido |
| 4 | Avançar status do pedido |
| 5 | Cancelar pedido |
| 6 | Listar pedidos |
| 0 | Sair |

## Regras do pedido

- Todo pedido começa como **Criado**
- Só dá para mudar os itens enquanto o pedido está **Criado**
- Só dá para avançar o pedido depois de pago
- Dá para cancelar até o pedido ser entregue
- Pedido **Entregue** ou **Cancelado** não pode mais mudar

## Como o projeto está organizado

```
index.php          o menu do terminal
src/
  modelo/          Item, Cardapio, Cliente, ItemPedido, Pedido, StatusPedido
  pagamento/       FormaPagamento, Pix, Cartao, Dinheiro
  servico/         PedidoService
  repositorio/     PedidoRepositorio
  excecao/         os erros do sistema
```

## Conceitos usados

- **SOLID:** as formas de pagamento seguem uma interface (`FormaPagamento`). Para criar uma forma nova, basta criar uma classe nova, sem mexer nas que já existem.
- **Refatoração:** o pagamento começou como uma classe com vários `if`. Depois foi separado em uma classe para cada forma de pagamento. O antes e o depois estão nos commits do GitHub.
- **Revisão e documentação:** o código tem comentários e este README explica o projeto.
- **Depuração:** os erros que apareceram foram achados lendo a mensagem do PHP, que mostra o arquivo e a linha do problema.
