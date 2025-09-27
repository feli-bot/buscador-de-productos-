


<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{


require 'header.php';

if ($_SESSION['ventas']==1) {

 ?>
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">

<!--box-header-->
<!--centro-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrar - Multiples - productos </title>
    <link type="text/css" rel="shortcut icon" href="assets/img/m1.png"/>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/home.css">
</head>

</thead>

<body>
   
    
<div class="container top">
<h3 class="text-center mt-5">Eliminacion y actualizacion de los productos

    <span style="float: right;">
        <button type="button" class="btn btn-info" id="btn_borrar">VACIAR</button>
    </span> 
</h3>
<h2>selec todos</h2>

<hr><br>

<?php
require_once ('config.php');
$QueryConsulta = ("SELECT * FROM articulo ORDER BY idarticulo");
$resultado     = mysqli_query($con, $QueryConsulta);
?>



<div class="panel-body">
            <div class="table-responsive">
                <table id="datatables-example" class="table table-striped table-bordered" width="100%" cellspacing="0">
                <thead>
    <tr>
        <th class="text-center">
            <input type="checkbox" id="select_all"> <!-- Checkbox para seleccionar todos -->
        </th>
        <th>codigo</th>
        <th>nombre</th>
        
 
    </tr>
</thead>

                    <tbody>
                        <?php
                       while ($dataRegistro = mysqli_fetch_assoc($resultado)) { ?>
                            <tr id="idarticulo<?php echo $dataRegistro['idarticulo']; ?>">
                                <td class="text-center">
                                    <?php echo $dataRegistro['idarticulo']; ?>
                                    <input type="checkbox" name="ids[]"  value="<?php echo $dataRegistro['idarticulo']; ?>" class="delete_checkbox"> 
                                </td>
                                <td><?php echo $dataRegistro['codigo']; ?></td>
                                <td><?php echo $dataRegistro['nombre']; ?></td>
                               
                                
                            
                              
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>  
            </div>
        </div>

        <div id="resp"></div>
  </div>


<script type="text/javascript" charset="utf-8" src="assets/js/jquery-3.3.1.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
$( "#btn_borrar" ).click(function() {

/**OPCION 1 */
    var ids_array = [];
      $("input:checkbox[class=delete_checkbox]:checked").each(function () {
        ids_array.push($(this).val());
      }); 

/****OPCION 2 */
/* var ids_array = [];
$('.delete_check:checked').each(function(i){
    ids_array[i] = $(this).val();		
}); */

if (ids_array.length>0) {
    //console.log(ids_array);

    url = "Delete.php";
        $.ajax({
            type: "POST",
            url: url,
            data: {ids_array: ids_array},
            success: function(data)
            {
        //Para recorrer todos los ids seleccionado, y desaparecerlos
        $.each(ids_array,function(indice,id) {
           // console.log('Indice es ' + indice + ' y id es: ' + id);
            var fila = $("#idarticulo" + id).remove(); //Oculto las filas eliminadas
            //console.log(fila);
          });
            
            $('#resp').html(data);
            }
        }); 
    }     

    }); 
});


</script>
<script type="text/javascript">
$(document).ready(function() {
    // Lógica para seleccionar/deseleccionar todas las casillas
    $('#select_all').click(function() {
        $('.delete_checkbox').prop('checked', this.checked);
    });

    // Asegúrate de que el estado de "Seleccionar todos" cambie si se desmarca alguna casilla
    $('.delete_checkbox').change(function() {
        if (!this.checked) {
            $('#select_all').prop('checked', false);
        }
        if ($('.delete_checkbox:checked').length === $('.delete_checkbox').length) {
            $('#select_all').prop('checked', true);
        }
    });

    // Lógica del botón "Eliminar" ya existente
    $("#btn_borrar").click(function() {
        var ids_array = [];
        $("input:checkbox[class=delete_checkbox]:checked").each(function () {
            ids_array.push($(this).val());
        });

        if (ids_array.length > 0) {
            url = "Delete.php";
            $.ajax({
                type: "POST",
                url: url,
                data: {ids_array: ids_array},
                success: function(data) {
                    $.each(ids_array, function(indice, id) {
                        $("#idarticulo" + id).remove(); // Oculto las filas eliminadas
                    });
                    $('#resp').html(data);
                }
            });
        }
    });
});
</script>

</body>
</html>


<!--centro fin-->
<?php


}else{
 require 'noacceso.php'; 
}

require 'footer.php';
 ?>
 <script src="scripts/venta.js"></script>
 <?php 
}

ob_end_flush();
  ?>


