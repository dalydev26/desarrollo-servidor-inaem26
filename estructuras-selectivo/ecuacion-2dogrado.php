<?php
//identificar las variables
//Coeficientes de la ecuación
$a = rand(0,100);
$b = rand(0,100);
$c = rand(0,100);

//Para mostra resultados
$resultado_1=null;
$resultado_2=null;

//Para la vista
$tipoEcuacion="";
$ecuacion ="{$a}x<sup>2</sup> + {$b}x + $c = 0";

$discriminate = ($b*$b)-(4*$a*$c);//Variable para saber si son ecuaciones reales o complejas (situación 3 y situacion 4)



//Evalúo las opciones pero en la medida de lo posible de una en una y probándolo

//Sitacion 1 ecuación de primer grado bx+c = 0
//Situacion 2ecuación inexistente  c= 0
//Sitacion 3Ecuación de segundo grado números reales ax²+bx+c= 0 con (b² -4ac) positivo
//Situacion 4Ecuación de segundo grado números complejos ax²+bx+c= 0 con (b² -4ac) negativo

if ($a===0){
    //Situacion 1 o 2
    if ($b===0){
//        situacion 1
        $tipoEcuacion= "Ecuación Inexistente";
    }else{
        //        situacion 2
        $tipoEcuacion= "Ecuiacion de primer grado";
        $resultado_1 = -$c/$b;
    }

}else{
//    Situacion 3 o 4
    if ($discriminate>=0){
        //Situacion 3
        $tipoEcuacion="Ecuación de segundo grado con número reales";
        $resultado_1 = sprintf("%.2f",(-$b+sqrt($discriminate))/2*$a);
        $resultado_2 = sprintf("%.2f",(-$b-sqrt($discriminate))/2*$a);
    }else{
        //situacion 4
        $tipoEcuacion="Ecuación de segundo grado con número complejos";
        $parte_real = -$b/2*$a;
        $parte_imaginaria = sqrt(-$discriminate)/2*$a;
        $resultado_1 = sprintf("%.2f + %.2f i",$parte_real , $parte_imaginaria );
        $resultado_2 = sprintf("%.2f - %.2f i",$parte_real , $parte_imaginaria );


        //situacion 4
    }
}




echo "<h1>$tipoEcuacion</h1>";
echo "<h1>$resultado_1</h1>";
echo "<h1>$resultado_2</h1>";






echo "<h1>$ecuacion</h1>";






?>
