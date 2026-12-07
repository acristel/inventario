<?php

function validarNombreProducto(string $nombre): bool
{
    $nombre = trim($nombre);

    return mb_strlen($nombre, 'UTF-8') >= 3
        && mb_strlen($nombre, 'UTF-8') <= 50;
}

function validarCantidadProducto($cantidad): bool
{
    return filter_var(
        $cantidad,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    ) !== false;
}

function validarUbicacionProducto(string $ubicacion): bool
{
    $longitud = mb_strlen(trim($ubicacion), 'UTF-8');

    return $longitud >= 3 && $longitud <= 15;
}
