<?php

$n = rand(1,20);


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

<?=$n;?>
<h1>el valor de n es
    <span style="color:green">
        <?php echo "$n";?>

        se puede escribir asi tambien &lt?="$n"?&gt
    </span></h1>

</body>
</html>