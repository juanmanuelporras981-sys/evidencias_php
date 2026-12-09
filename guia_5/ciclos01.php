<?php
//caso 1: echo antes de incrementar
$n = 1;
while ($n < 5) {
    echo $n . " "; //muestra:1 2 3 4
    $n++;
}

//caso 2: incrementar antes de echo
$n = 1;
while ($n < 5) {
    $n++; 
    echo $n . " "; // muestra 1 2 3 4 5
}

//caso 3: incluyendo el limite con <=
$n = 1;
while ($n <= 5) {
    echo $n ." "; //muestra: 1 2 3 4 5
    $n++;
}
?>
