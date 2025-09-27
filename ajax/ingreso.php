<?php 
require_once "../modelos/Ingreso.php";

if (strlen(session_id()) < 1) 
    session_start();

$ingreso = new Ingreso();

// Recibir los datos enviados desde el formulario (AJAX)
$d1 = $_POST['d1']; // imagen
$d2 = $_POST['d2']; // caducidad
$d3 = $_POST['d3']; // código
$d4 = $_POST['d4']; // nombre
$d5 = $_POST['d5']; // unidad_medida
$d6 = $_POST['d6']; // stock
$d7 = $_POST['d7']; // almacen
$d8 = $_POST['d8']; // ubicaciones
$d9 = $_POST['d9']; // ua

// Validar que todos los datos estén presentes
if (isset($d1, $d2, $d3, $d4, $d5, $d6, $d7, $d8, $d9)) {
    // Llamar al método insertar del modelo
    if ($ingreso->insertar($d1, $d2, $d3, $d4, $d5, $d6, $d7, $d8, $d9)) {
        echo "Datos registrados correctamente";
    } else {
        echo "Error al registrar los datos";
    }
} else {
    echo "Faltan datos para realizar la operación";
}
?>
