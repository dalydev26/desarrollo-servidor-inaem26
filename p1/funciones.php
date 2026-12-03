<?php

$valorDia=rand(1,31);
$valorMes=rand(1,12);
$valorAno=rand(1970,2026);



$fecha_corta=sprintf("%2d-%2d-%2d", $valorDia, $valorMes, $valorAno );
$valorAno=$valorAno %100;
$fechaCompleta= sprintf("%02d-%02d-%d", $valorDia, $valorMes, $valorAno );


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

<h1>  <?=$fecha_corta?></h1>

<h1>  <?=$fechaCompleta?></h1>


</body>
</html>
