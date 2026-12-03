<?php
// Exercício 1: Verificação de idade
echo "Digite sua idade: ";
$idade = (int)trim(fgets(STDIN));

if ($idade < 18) {
    echo "Você é menor de idade.\n";
} elseif ($idade < 60) {
    echo "Você é adulto.\n";
} else {
    echo "Você é idoso.\n";
}
?>