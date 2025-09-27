<?php
include('global.php');
$idRegistros = $_REQUEST['ids_array'];


foreach ($idRegistros as $Registro) {

$DeleteRegistro = ("DELETE FROM articulo WHERE idarticulo= '".$Registro."' ");
mysqli_query($con, $DeleteRegistro); 

} 

?>