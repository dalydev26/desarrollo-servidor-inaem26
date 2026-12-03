
<?php
// 1. Generar un número aleatorio entre 1 y 10

$numero = rand(1, 10);

// 2. Inicializar el acumulador en 1 y una cadena para la operación
$factorial = 1;
$desglose = "";

// 3. Calcular el factorial y construir el texto del desglose
for ($i = 1; $i <= $numero; $i++) {
    $factorial *= $i;
    $desglose .= $i;

    // Añadir la "x" solo si no es el último número
    if ($i < $numero) {
        $desglose .= "x";
    }
}

// 4. Guardar el resultado en la variable $mensaje
$mensaje = $numero . "! = " . $desglose . " = " . $factorial;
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
        <h1>Factorial de un número</h1>
        <p> Realiza un programa PHP que genere un número aleatorio entre 1 y 10 y calcule su factorial.

            El factorial de un número es el producto de todos los números naturales comprendidos entre 1 y dicho número.

        </p>
        <p>Utiliza una estructura repetitiva y el operador de asignación compuesta *= para calcular el factorial.

            Muestra el número generado y el resultado obtenido.</p>
    </section>

    <section class="box">
        <h2>Resultado del Factorial</h2>

        <!-- Aquí se imprime la variable $mensaje en el HTML -->
        <p><?php echo $mensaje; ?></p>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
    </section>

</div>

</body>
</html>

