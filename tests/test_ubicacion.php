<?php

require_once __DIR__ . '/../src/validaciones.php';

$casos = [
    ['Ubicación válida', 'Pasillo 2', true],
    ['Límite mínimo: 3 caracteres', 'A01', true],
    ['Límite máximo: 15 caracteres', '123456789012345', true],
    ['Debajo del mínimo: 2 caracteres', 'A1', false],
    ['Arriba del máximo: 16 caracteres', '1234567890123456', false],
];

$fallos = 0;

foreach ($casos as [$nombre, $entrada, $esperado]) {
    $obtenido = validarUbicacionProducto($entrada);
    $paso = $obtenido === $esperado;

    if (!$paso) {
        $fallos++;
    }

    printf(
        "%s | %s | Entrada: %s | Esperado: %s | Obtenido: %s\n",
        $paso ? 'PASS' : 'FAIL',
        $nombre,
        $entrada,
        $esperado ? 'válida' : 'inválida',
        $obtenido ? 'válida' : 'inválida'
    );
}

printf("\nPruebas ejecutadas: %d | Fallos: %d\n", count($casos), $fallos);
exit($fallos > 0 ? 1 : 0);