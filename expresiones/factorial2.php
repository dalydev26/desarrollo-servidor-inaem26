<?php
$numero = rand(0, 10); // Cambiado a 0 para que también pueda salir el ejemplo del 0
$factorial = 1;
$frase = "";

if ($numero !=0) {
    for ($n = 1; $n <= $numero; $n++) {
        $factorial *= $n;
    }
}

$frase .= "<h1> el factorial de $numero es $factorial </h1>";

echo $frase;
?>


