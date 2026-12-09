<?php

$empresa = "Girardot Travel & Tours";
$fundacion = 2018;

$servicio = [
    "nombre" => "Paseo Nautico por el Rio Magdalena",
    "precio_cop" => 85000,
    "disponible" => true,
    "categoria" => "Ecoturismo"
];


$servicioObj = (object)$servicio;

echo "<h2>Ficha Tecnica del Servicio  $empresa (Fundada en $fundacion)</h2>";
echo "<b>Servicio:</b> " . $servicioObj->nombre . "<br>";
echo "<b>Precio COP:</b> $" . number_format($servicioObj->precio_cop, 2) . "<br>";
echo "<b>Categoria:</b> " . $servicioObj->categoria . "<br>";
echo "<b>Estado:</b> " . ($servicioObj->disponible ? "Disponible" : "Agotado") . "<br><br>";

echo "<h3>Inspeccion Diagnostica de Memoria:</h3>";
var_dump($servicioObj);
?>