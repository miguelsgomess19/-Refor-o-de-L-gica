<?php
// Exercício 3: Verificação de divisibilidade
echo "Digite o primeiro número: ";
$num1 = (int)trim(fgets(STDIN));

echo "Digite o segundo número: ";
$num2 = (int)trim(fgets(STDIN));

if ($num2 == 0) {
    echo "Erro: Divisão por zero não é permitida.\n";
} elseif ($num1 % $num2 == 0) {
    echo "$num1 é divisível por $num2.\n";
} else {
    echo "$num1 NÃO é divisível por $num2.\n";
}
?>