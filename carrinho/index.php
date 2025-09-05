<?php

include_once 'cart.php';

$cart = new ShoppingCart();

echo $cart->adicionarProduto(1, 2) . PHP_EOL;
echo $cart->adicionarProduto(3, 10) . PHP_EOL; 
echo $cart->removerProduto(2) . PHP_EOL; 
echo $cart->aplicarCupom("DESCONTO10") . PHP_EOL;

$resumo = $cart->resumoCarrinho();

echo "Resumo do Carrinho:" . PHP_EOL;
foreach ($resumo['itens'] as $item) {
    echo "- {$item['nome']} | Qtd: {$item['quantidade']} | Subtotal: R$ {$item['subtotal']}" . PHP_EOL;
}
echo "Total final: R$ {$resumo['total']}" . PHP_EOL;



