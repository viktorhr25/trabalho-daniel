<?php
 
require_once 'item.php';

class itemPedido 
{
    public function __construct(private Item $item, private int $quantidade )
    {
        if($quantidade <= 0){
            throw new InvalidArgumentException("A quantidade deve ser maior que zero."); #lança uma mensagem de erro caso a quantidade digitada seja menor ou igual a zero
        }

    }

    public function getItem(): Item
    {
        return $this->item;
    }

    public function getQuantidade(): int
    {
        return $this->quantidade;
    }
    private function validarQuantidade(int $quantidade): void
    {
        if ($quantidade <= 0) {
            throw new InvalidArgumentException("A quantidade deve ser maior que zero.");
        }
    }

    public function aumentarQuantidade(int $qtd): void
    {
        $this->validarQuantidade($qtd);
        $this->quantidade += $qtd;
    }

    public function diminuirQuantidade(int $qtd): void
    {
        $this->validarQuantidade($qtd);

        $restante = $this->quantidade - $qtd;
        $this->validarQuantidade($restante);

        $this->quantidade = $restante;
    }

    public function calcularSubtotal(): float
    {
        return $this->item->getPreco() * $this->quantidade;
    }

}
