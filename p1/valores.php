<?php

//Valores enteros
//echo "<h1>10</h1>";
var_dump($var=5);
echo "<br/>";

//Valores reales

//echo "<h1>1.1</h1>";
var_dump($var=5.25);
echo "<br/>";
//valores string
//echo "<h1>esto es una cadena</h1>";


//valores null
$var=null;
//echo "<h1>$var-</h1>";
var_dump($var);
echo "<br/>";

//valor string
$var ="mi nombre";
var_dump($var);
echo "<br/>";
$var ="otro string nombre";
var_dump($var);
echo "<br/>";

//valor buleanos
$var=true;
var_dump($var);
echo "<br/>";
$var=false;
var_dump($var);
echo "<br/>";

//valores compuestos ARRAYS (coleccion de valores)
$var =[1,2,"maria", [1,1,2], true, false, null,];
var_dump($var);
echo "<br/>";

//valores tipo objeto
class Persona {
    public $nombre;
    public $edad;
}

$var= new Persona();
var_dump($var);




?>
