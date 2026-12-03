<?php

echo "<h1>esto es una frase</h1>";
$n=64;
printf("valor decimal -%x",$n);

//GENERO UN VALOR ALEATORIO ENTRE 33 Y 127
//MUESTRO UNA TABLA HTML CON LOS VALORES DECIMALES (d), octal (½o), binario(%b), hexadecimal %x y caracter (%c)

// entrada de datos
$valor=rand(33,127);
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

<table border="1px solid green">
    <tr>
        <th>decimal</th>
        <th>octal</th>
        <th>binario</th>
        <th>hexadecimal</th>
        <th>caracter</th>
    </tr>

    <tr>
        <td><?php printf("%d",$valor)?></td>
        <td><?php printf("%o",$valor)?></td>
        <td><?php printf("%b",$valor)?></td>
        <td><?php printf("%x",$valor)?></td>
        <td><?php printf("%c",$valor)?></td>
    </tr>
</table>

</body>
</html>






