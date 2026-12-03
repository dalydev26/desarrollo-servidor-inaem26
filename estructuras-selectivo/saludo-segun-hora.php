<?php

$hora=rand(0,23);
$fecha=date("H");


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


<?php if ($hora >= 6 AND $hora<=11): ?>
<h2>buenos dias</h2>
    <h2>son las las <?=$hora?> de la mañana</h2>
<p>es hora de comenzar el dia!</p>


<?php elseif ($hora >=12 AND $hora<=19): ?>
<h2>buenas tardes</h2>
    <h2>son las <?=$hora?> de la tarde</h2>
<p>disfruta de la tarde!</p>


<?php else:?>
<h2>buenas noches</h2>

<h2>son las <?=$hora?> de la noche</h2>
<p>hora de descansar</p>


<?php endif; ?>

</body>
</html>