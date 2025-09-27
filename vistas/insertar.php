<?php
// Conexión a la base de datos
define('SERVIDOR','localhost');
define('USUARIO','root');
define('PASSWORD','abc12345');
define('BD','dbsistema');

$servidor="mysql:dbname=".BD.";host=".SERVIDOR;
try {
    $pdo = new PDO($servidor, USUARIO, PASSWORD, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
} catch (PDOException $e) {
    echo "<script>alert('Error al conectar con la base de datos');</script>";
}

// Verificamos si recibimos el array de datos
if (isset($_POST['batchData'])) {
    $batchData = $_POST['batchData']; // Lote de datos recibido
    error_log("Datos recibidos: " . print_r($batchData, true)); // Para depurar

    // Desactivar el autocommit para usar transacciones
    $pdo->beginTransaction();

    try {
        foreach ($batchData as $row) {
            // Asegurarnos de que la fila tenga exactamente 8 elementos
            if (count($row) == 8) {
                $d1 = $row[0]; // caducidad
                $d2 = $row[1]; // código
                $d3 = $row[2]; // nombre
                $d4 = $row[3]; // unidad_medida
                $d5 = $row[4]; // stock
                $d6 = $row[5]; // almacen
                $d7 = $row[6]; // ubicaciones
                $d8 = $row[7]; // ua

                // Preparamos la consulta SQL para insertar los datos
                $sentencia = $pdo->prepare("INSERT INTO articulo
                    (codigo, nombre, stock, almacen, imagen, ua, caducidad, unidad_medida, ubicaciones, idcategoria) 
                    VALUES(:codigo, :nombre, :stock, :almacen, :imagen, :ua, :caducidad, :unidad_medida, :ubicaciones, :idcategoria)");

                // Asignamos los parámetros a la consulta
                $sentencia->bindParam(':caducidad', $d1);
                $sentencia->bindParam(':codigo', $d2);
                $sentencia->bindParam(':nombre', $d3);
                $sentencia->bindParam(':unidad_medida', $d4);
                $sentencia->bindParam(':stock', $d5);
                $sentencia->bindParam(':almacen', $d6);
                $sentencia->bindParam(':ubicaciones', $d7);
                $sentencia->bindParam(':ua', $d8);
                $sentencia->bindParam(':idcategoria', $d6); // Si la categoría depende de otro dato, ajustarlo
                $sentencia->bindParam(':imagen', $d2); // Ajustar si es necesario

                // Ejecutamos la consulta
                if (!$sentencia->execute()) {
                    error_log("Error al ejecutar la sentencia: " . implode(" ", $sentencia->errorInfo())); // Depuración
                }
            } else {
                // Si la fila no tiene 8 elementos, registramos un error
                error_log("Error: la fila no contiene 8 elementos: " . print_r($row, true)); // Depuración
            }
        }

        // Confirmamos los cambios en la base de datos
        $pdo->commit();
        echo "Lote de datos insertado correctamente.";
    } catch (Exception $e) {
        // Si ocurre un error, hacemos un rollback
        $pdo->rollBack();
        error_log("Error al insertar datos: " . $e->getMessage()); // Depuración
        echo "Error al insertar datos: " . $e->getMessage();
    }
} else {
    echo "No se recibieron datos.";
}
?>
