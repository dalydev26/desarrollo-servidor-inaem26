<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


$password="";
$caracteres_especiales=0;



//Obténer 2 caraceres especiales y meterlos en password
// (33-47)(58-64) (91-96)(123-126)
for($n=0; $n<2; $n++) {
    $intervalo = rand(1, 4);
    $password .= match ($intervalo) {
        1 => chr(rand(33, 47)),
        2 => chr(rand(58, 64)),
        3 => chr(rand(91, 96)),
        4 => chr(rand(123, 126)),
    };
}
$password = chr(rand(48,57)); //Un numero
$password .= match(rand(1,2)){
    1 => chr(rand(65, 90)), //minúsculas
    2=> chr(rand(97, 122)), //mayúsculas
};

for ($n=0; $n<3; $n++) {
    $password .= chr(rand(33,127));
}

$password = str_shuffle($password);


?>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
        <?=$password?>
    </section>

</div>

</body>
</html>