<?php

//ejercicio 1 verificar edad
$edad= rand(8,25);

echo ($edad<18)? "$edad eres menor": "$edad eres mayor de edad";

//ejercicio 2 verificar si un numero es par

$n=rand(1,100);

$msj=($n%2===0)? "$n es par":"$n es impar";

//Ejercicio 3 verificar numero mayor entre dos valores

$n1= rand(1,100);
$n2= rand(1,100);
$mayor=null;

$mayor=($n1>$n2)? $n1:$n2;

echo "<h1> de $n1 y $n2 el mayor es $mayor</h1>";

