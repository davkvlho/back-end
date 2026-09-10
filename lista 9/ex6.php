<?php

$musicas = ["One For The Road", "Knee Socks", "No. 1 Party Anthem", "Stop The World Cause I Wanna Get Out With You", "Why'd You Only Call Me When You High?", "R. U. Mine?"];
$soma = 0;

foreach($musicas as $arctic){
    echo "$arctic<br>";
    $soma = $soma + 1;
}

echo "A sua playlist tem $soma músicas"

?>