<?php

class ShoppingCart
{
    private array $produtos;
    private array $carrinho = [];
    private float $desconto = 0.0;

    public function __construct()
    {
        $this->produtos = [
            ['id' => 1, 'nome' => 'Camiseta', 'preco' => 59.90, 'estoque' => 10],
            ['id' => 2, 'nome' => 'Calça Jeans', 'preco' => 129.90, 'estoque' => 5],
            ['id' => 3, 'nome' => 'Tênis', 'preco' => 199.90, 'estoque' => 3],
            ['id' => 4, 'nome' => 'Jaqueta', 'preco' => 359.90, 'estoque' => 3],
            ['id' => 5, 'nome' => 'Shorts', 'preco' => 79.90, 'estoque' => 3],
            ['id' => 6, 'nome' => 'Blusa', 'preco' => 219.90, 'estoque' => 3],
        ];
    }

    public function listarProdutos(): array
    {
        return $this->produtos;
    }

    public function adicionarProduto(int $id, int $quantidade): string
    {
        foreach ($this->produtos as &$produto) {
            if ($produto['id'] === $id) {
                if ($produto['estoque'] >= $quantidade) {
                    $produto['estoque'] -= $quantidade;

                    if (isset($this->carrinho[$id])) {
                        $this->carrinho[$id]['quantidade'] += $quantidade;
                    } else {
                        $this->carrinho[$id] = [
                            'id' => $produto['id'],
                            'nome' => $produto['nome'],
                            'preco' => $produto['preco'],
                            'quantidade' => $quantidade,
                        ];
                    }
                    return "Produto adicionado";
                }
                return "Estoque insuficiente";
            }
        }
        return "Produto não encontrado";
    }

    public function removerProduto(int $id): string
    {
        if (isset($this->carrinho[$id])) {
            unset($this->carrinho[$id]);
            return "Produto removido";
        }
        return "Produto não estava no carrinho";
    }

    public function aplicarCupom(string $cupom): string
    {
        if ($cupom === 'DESCONTO10') {
            $this->desconto = 0.1;
            return "Cupom aplicado";
        }
        return "Cupom inválido";
    }

    public function resumoCarrinho(): array
    {
        $total = 0;
        $itens = [];

        foreach ($this->carrinho as $item) {
            $subtotal = $item['preco'] * $item['quantidade'];
            $total += $subtotal;
            $itens[] = [
                'nome' => $item['nome'],
                'quantidade' => $item['quantidade'],
                'subtotal' => $subtotal
            ];
        }

        if ($this->desconto > 0) {
            $total = $total - ($total * $this->desconto);
        }

        return [
            'itens' => $itens,
            'total' => $total,
            'desconto_aplicado' => $this->desconto > 0
        ];
    }
}
