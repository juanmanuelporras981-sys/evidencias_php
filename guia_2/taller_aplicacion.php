<?php
declare(strict_types=1);


$empresa = "Rio Magdalena Tours Girardot";
$anioFundacion = 2018;


$servicio = [
    "nombre" => "Paseo en Lancha y Tour Gastronomico",
    "precio" => 85000,
    "disponible" => true,
    "categoria" => "Turismo Fluvial"
];


$servicioObj = (object) $servicio;


$estadoDisponibilidad = $servicioObj->disponible ? "Disponible" : "No disponible";


echo "<h2>Ficha Tecnica del Servicio - $empresa</h2>";
echo "<strong>Ano de fundacion:</strong> $anioFundacion <br>";
echo "<strong>Servicio:</strong> $servicioObj->nombre <br>";
echo "<strong>Categoria:</strong> $servicioObj->categoria <br>";
echo "<strong>Precio:</strong> $" . number_format($servicioObj->precio, 0, ",", ".") . " COP <br>";
echo "<strong>Disponibilidad:</strong> $estadoDisponibilidad <br>";
?>
