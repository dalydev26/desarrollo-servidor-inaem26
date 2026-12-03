<?php

//declaramos las variamos

$cuenta_corriente=1000;
$cuenta_ahorro=2000;
$tipo_cuenta="ahorro";


// Aplicamos el operador de referencia (=&) usando $tipo_cuenta
if ($tipo_cuenta == "ahorro") {
    $saldo =& $cuenta_ahorro;
} else {
    $saldo =& $cuenta_corriente;
}


//ingreso

$saldo+=200;

echo "<h1>saldo en cuenta corriente con un ingreso de 200 en $tipo_cuenta $cuenta_corriente</h1>";
echo "<h1>saldo en cuenta ahorro con un ingreso de 200 en $tipo_cuenta  $cuenta_ahorro</h1>";


//gasto
$saldo-=100;


echo "<h1>el saldo en cuenta corriente con un gasto de 100  $cuenta_corriente</h1>";
echo "<h1>saldo en cuenta corrientes $cuenta_ahorro</h1>";




?>
