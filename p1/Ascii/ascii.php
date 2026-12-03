<?php
//Controlador
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/styles.css"
</head>
<body>
<table>
    <caption>TABLA ASCII</caption>
    <tr>
        <th>Código</th>
        <th>Carácter</th>
    </tr>
    <!--    --><?php
    //    //repetir desde el 33 hasta el 127
    //    // crear una fila
    //    //con un código y un caracter
    for ($n=32; $n<127; $n++){
        echo "<tr>";
        echo "<td>$n</td>";
        $letra = chr($n);
        echo "<td>$letra</td>";
        echo "</tr>";
        //Alternativamente podría usar un printf
        //printf("<tr><td>%d</td>%c<td></td></tr>", $n,$n);

    }

    ?>

</table>

</body>
</html>