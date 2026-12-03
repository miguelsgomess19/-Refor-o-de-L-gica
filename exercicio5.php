<?php
// Exercício 5: Verificação de notas
echo "Digite sua nota: ";
$nota = (float)trim(fgets(STDIN));

if ($nota >= 7) {
    echo "Aprovado!\n";
} else {
    echo "Reprovado.\n";
}
?>