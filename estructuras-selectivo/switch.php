<?php


$mes= rand(1,15);

//el nombre de mes contendra
//su valor en texto si es un mes correcto (enero, febrero..)
//si el valor es incorrecto pondra "mes incorrecto" (0 13 14 15)
$nombre="";


switch ($mes) {
    case 1:
        $nombre="Enero";
        break;
    case 2:
        $nombre="Febrero";
        break;
    case 3:
        $nombre="Marzo";
        break;
    case 4:
        $nombre="Abril";
        break;
    case 5:
        $nombre="Mayo";
        break;
    case 6:
        $nombre="Junio";
        break;
    case 7:
        $nombre="Julio";
        break;
    case 8:
        $nombre="Agosto";
        break;
    case 9:
        $nombre="Septiembre";
        break;
    case 10:
        $nombre="Octubre";
        break;
    case 11:
        $nombre="Noviembre";
        break;
    case 12:
        $nombre="Diciembre";
        break;

    default:
        echo "Mes Incorrecto";
}
echo "<h1>el mes $mes tiene por nombre $nombre</h1>";


// SEGUNGO EJERCICIO CON SWITCH
//el nombre del mes contendrá:
//su valor en texto si es un mes correcto (enero, febrero...)
//si el valor es incorrecto pondra "mes incorrecto (0,13,14,15)"

$dias = "";
$nombre="";

switch ($mes) {

    case 1:
        $nombre= $nombre==""? "Enero":$nombre;
    case 3:
        $nombre="Enero";
    case 5:
        $nombre="Enero";
    case 7:
    case 8:
    case 10:
    case 12:
        $dias = 31;
        break;
    case 4:
    case 6:
    case 7:
    case 11:
        $dias = 30;
        break;
    case 2:
        $dias = "29 o 28";
        break;
    default:
        $dias=null;
}


 if($dias==null){
     echo "<h1>el mes $mes es incorrecto<h1>";
 }
else{
    echo "<h1>El mes $mes tiene $dias dias</h1>";

}




?>
