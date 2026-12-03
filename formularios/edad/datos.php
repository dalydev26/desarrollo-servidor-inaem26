<?php
//echo "<h1> programando PHP...!!!</h1>";
$nombre=$_POST["name"];
$edad=$_POST["edad"];
$mensaje="";

switch ($edad){
    case $edad<=2:
        $mensaje="de bebe";
        break;
    case $edad<=10:
        $mensaje="de Niñez";
        break;
    case $edad<=17:
        $mensaje="de Adolescente";
        break;
    case $edad<=26:
        $mensaje=" de Juventud";
        break;
    case $edad<=59:
        $mensaje=" de Adultez";
        break;
    case $edad<=80:
        $mensaje=" de Experimentado";
        break;
    case $edad>=80:
        $mensaje=" de Disfrutando la vida";
        break;

}





?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>
hola <?=$nombre?> tienes <?=$edad?> años
</h1>

<h1>Estas en esta etapa <?=$mensaje?></h1>
<br>
<a href="index.html">Volver al Index</a>

</body>
</html>
