<?php
$nota = 7;

if ($nota < 0 || $nota > 10) {
    echo "Nota no válida.\n";
} else {
    if ($nota < 5) {
        echo "Suspenso.\n";
    } elseif ($nota < 7) {
        echo "Aprobado.\n";
    } elseif ($nota < 9) {
        echo "Notable.\n";
    } else {
        echo "Sobresaliente.\n";
    }

    if ($nota == 5) {
        echo "Has alcanzado el aprobado justo. \n";

    }
}

//Para que muestre el mismo mensaje en los 3
$nota = 7;

echo "La nota es: $nota\n";

if ($nota == 5 || $nota == 7 || $nota == 9) {
    echo "La nota es exactamente 5, 7 o 9.\n";
}
