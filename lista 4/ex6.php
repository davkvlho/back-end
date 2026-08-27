<?php

$idade = 50;
$deficiencia = "Não";
$gestante = "Não";

echo "--- SISTEMA DE TRIAGEM --- <br><br>";
if ($idade >= 60 || $deficiencia == "sim" || $gestante == "sim") {
    echo "Resultado: Atendimento prioritário <br>";
} 
else {
    echo "Resultado:Atendimento normal <br>";
}