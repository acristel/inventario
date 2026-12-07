<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$ubicacion = $_POST['ubicacion'] ?? '';

// Comprobar el tipo de datos
if (!is_string($nombre) || !is_string($cantidad) || !is_string($ubicacion)) {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Eliminar espacios innecesarios
$nombre = trim($nombre);
$cantidad = trim($cantidad);
$ubicacion = trim($ubicacion);

// Verificar campos vacíos
if ($nombre === '' || $cantidad === '' || $ubicacion === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validar el nombre
if (!validarNombreProducto($nombre)) {
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

// Validar la cantidad
if (!validarCantidadProducto($cantidad)) {
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

// Validar la ubicación
if (!validarUbicacionProducto($ubicacion)) {
    header('Location: index.php?estado=ubicacion_invalida');
    exit;
}

// Guardar en la base de datos
$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, cantidad, ubicacion)
     VALUES (:nombre, :cantidad, :ubicacion)'
);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => (int) $cantidad,
    'ubicacion' => $ubicacion
]);

// Regresar al formulario
header('Location: index.php?estado=guardado');
exit;