<?php

$a=rand(1,100);
$b=rand(1,100);

if($a>$b){

    $mayor=$a;
} else{
    $mayor=$b;
}

$mayor=$a>$b? $a:$b;

//mensaje en los casos si a es mayor q b
switch(true){



}

$msj=match (true){
    $a>$b=>"$a es mayor que $b",
    $a<$b=>"$a es menor que $b",
    $a===$b=>"$a es es igual que $b"
};
