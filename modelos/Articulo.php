<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Articulo{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($idcategoria,$codigo,$nombre,$stock,$almacen,$imagen,$ua,$caducidad,$unidad_medida,$ubicaciones){
	$sql="INSERT INTO articulo (idcategoria,codigo,nombre,stock,almacen,imagen,ua,caducidad,unidad_medida,ubicaciones)
	 VALUES ('$idcategoria','$codigo','$nombre','$stock','$almacen','$imagen','$ua','$caducidad','$unidad_medida','$ubicaciones')";
	return ejecutarConsulta($sql);
}

public function editar($idarticulo,$idcategoria,$codigo,$nombre,$stock,$almacen,$imagen,$ua,$caducidad,$unidad_medida,$ubicaciones){
	$sql="UPDATE articulo SET idcategoria='$idcategoria',codigo='$codigo', nombre='$nombre',stock='$stock',almacen='$almacen',imagen='$imagen',ua='$ua',caducidad='$caducidad',unidad_medida='$unidad_medida',ubicaciones='$ubicaciones'
	WHERE idarticulo='$idarticulo'";
	return ejecutarConsulta($sql);
}
/*
public function desactivar($idarticulo){
	$sql="UPDATE articulo SET condicion='0' WHERE idarticulo='$idarticulo'";
	return ejecutarConsulta($sql);
}

public function activar($idarticulo){
	$sql="UPDATE articulo SET condicion='1' WHERE idarticulo='$idarticulo'";
	return ejecutarConsulta($sql);
}

public function eliminar($idarticulo){
    // Consulta SQL para eliminar el artículo por su id
    $sql = "DELETE FROM articulo WHERE idarticulo='$idarticulo'";
    return ejecutarConsulta($sql);
}*/

public function desactivar($idarticulo){
	$sql = "DELETE FROM articulo WHERE idarticulo='$idarticulo'";
    return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idarticulo){
	$sql="SELECT * FROM articulo WHERE idarticulo='$idarticulo'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros 
public function listar(){
	$sql="SELECT a.idarticulo,a.idcategoria,c.nombre as categoria,a.codigo, a.nombre,a.stock,a.almacen,a.imagen,a.condicion,a.ua,a.caducidad,a.unidad_medida,a.ubicaciones FROM articulo a INNER JOIN Categoria c ON a.idcategoria=c.idcategoria";
	return ejecutarConsulta($sql);
}


}
 ?>
