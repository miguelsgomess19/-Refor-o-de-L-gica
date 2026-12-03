<?php
// Exercício 4: Verificação de temperatura
echo "Digite a temperatura: ";
$temp = (float)trim(fgets(STDIN));

if ($temp < 15) {
    echo "Está frio.\n";
} elseif ($temp <= 25) {
    echo "Está agradável.\n";
} else {
    echo "Está quente.\n";
}
?>