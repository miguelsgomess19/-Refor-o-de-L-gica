<?php
// Exercício 9: Soma dos números em uma lista
$numeros = [10, 20, 30, 40, 50];

$soma = 0;
foreach ($numeros as $num) {
    $soma += $num;
}

echo "Números: " . implode(", ", $numeros) . "\n";
echo "Soma total: $soma\n";
?>