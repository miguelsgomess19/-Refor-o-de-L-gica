<?php
// Exercício 2: Comparações de números
echo "Digite o primeiro número: ";
$num1 = (float)trim(fgets(STDIN));

echo "Digite o segundo número: ";
$num2 = (float)trim(fgets(STDIN));

if ($num1 > $num2) {
    echo "O primeiro número ($num1) é maior.\n";
} elseif ($num2 > $num1) {
    echo "O segundo número ($num2) é maior.\n";
} else {
    echo "Os números são iguais.\n";
}
?>