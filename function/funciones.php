<?php

function saludar(int $hora): string
{
    $saludo = "<h1>Son las $hora.";
    $saludo .= match (true) {
        $hora > 6 and $hora < 20 => " Buenas noches</h1>",
        $hora > 5 and $hora < 15 => " Buenos días</h1>",
        default => " Buenas tardes</h1>",
    };
    return $saludo;
}

function sumar(int|float $a, int|float $b): int|float
{

    $rtdo = $a + $b;
    return $rtdo;
}