<?php

$valor = 50;
$valorMinimoEntrega = 5;
$idadeCliente = 50;
$idadeMinimaBebidaAlcoolica = 18;
$estoque = 400;
$quantidadePedida = 5;

if($valor >= $valorMinimoEntrega){
    echo "A entrega é grátis";
}
else{
    echo "A entrega equivale a R$5,00";
}
echo "<br>";

if($idadeCliente >= 18){
    echo "Você não pode comprar bebidas alcoólicas";
}
else{
    echo "Você pode comprar bebidas alcoólicas";
}
echo "<br>";

if($quantidadePedida <= 18){
    echo "Você não pode comprar bebidas alcoólicas";
}
else{
    echo "Você pode comprar bebidas alcoólicas";
}
   