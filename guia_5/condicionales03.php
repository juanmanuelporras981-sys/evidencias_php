<?php
//sintaxis moderna PHP 8.x con match
$dia = "sabado";
$resultado = match ($dia) {
    "sabado"  => "voy a estudiar PHP",
    "viernes" => "voy a la fiesta",
    "domingo" => "voy a descansar",
    default   => "voy a la universidad",
};
echo $resultado;
?>