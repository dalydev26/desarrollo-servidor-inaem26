<?php
//funcion que devuelve segundo transcurridos 1/1/1970
$time =time();

echo "<h1>$time</h1>";
$fecha= date('d-m-Y H:i:s',$time);

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Refresh" content="1">

    <title>Document</title>
</head>
<body>
<?=$time?>

<?= "<h1> $fecha </h1>"?>

</body>
</html>
