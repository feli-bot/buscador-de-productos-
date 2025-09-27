<?php 
require "../config/Conexion.php";

class Ingreso {
    // Método para insertar datos
    public function insertar($d1, $d2, $d3, $d4, $d5, $d6, $d7, $d8, $d9) {
        $sql = "INSERT INTO articulo (codigo, nombre, stock, almacen, imagen, ua, caducidad, unidad_medida, ubicaciones)
                VALUES ('$d3', '$d4', '$d6', '$d7', '$d1', '$d9', '$d2', '$d5', '$d8')";
        return ejecutarConsulta($sql); // Usamos la función ejecutarConsulta de mysqli
    }

    // Otros métodos pueden ser ajustados de manera similar...
}
?>
