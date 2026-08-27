<?php

$ingresso = "não";
$cortesia = "sim";

echo "Bem vindo ao camarote da FAPI 🐎 <br>";

if($ingresso == "sim" || $cortesia == "sim"){
    echo "Pode entrar e curtir a noite!";
}
else{
    echo "Sem ingresso ou cortesia";
}