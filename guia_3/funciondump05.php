<?php

$verduras = ["verdura1" => "lechuga", "verdura2" => "cebolla"];
$frutas = (object)["fruta1" => "pera", "fruta2" => "manzana"];

echo "Verdura 1 (Array): " . $verduras['verdura1'] . "<br>";
echo "Fruta 1 (Objeto): " . $frutas->fruta1 . "<br>";

var_dump($verduras);
var_dump($frutas);
?>