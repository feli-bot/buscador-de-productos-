<?php 
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{

require 'header.php';
if ($_SESSION['almacen']==1) {
 ?>
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border">
  <h1 class="box-title">PRODUCTOS <button class="btn btn-success" onclick="mostrarform(true)" id="btnagregar"><i class="fa fa-plus-circle"></i>Agregar</button> <a target="_blank" href="../reportes/rptarticulos.php"><button class="btn btn-info">X</button></a></h1>
  <div class="box-tools pull-right">
  </div>
</div>

<!-- Buscador rediseñado -->
<div class="box-tools">
  <div class="row">
    <div class="col-md-10 col-md-offset-1">
      <div class="search-container">
        <h4 class="search-title">BÚSQUEDA POR CLAVE DE PRODUCTO</h4>
        <div class="input-group">
          <div class="input-group-addon search-icon">
            <i class="fa fa-barcode fa-lg"></i>
          </div>
          <input type="text" class="form-control search-input" id="searchInput" placeholder="Ingrese la clave del producto...">
          <span class="input-group-btn">
            <!-- <button class="btn search-button" type="button" id="searchButton">
              <i class="fa fa-search"></i> Buscar
            </button>
             
            <button class="btn clear-button" type="button" id="clearSearch">
              <i class="fa fa-times"></i> Limpiar
            </button>-->
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

   <!-- Imagen en el centro 
   <div style="text-align:center;">
            <img src="../files/usuarios/merza.jpg" alt="Imagen de bienvenida" style="width: 10%; max-width: 200px; margin-top: 10px;">
   </div> -->

<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opc</th>
      <th>Status</th>
      <th>Clave</th>
      <th>Nombre</th>
      <th>Medida</th>
      <th>Stock</th>
      <th>Imagen</th>
      <th>Almacen</th>
      <th>Caducidad</th>
      <th>Ubicaciones</th>
      <th>UA</th>
    </thead>
    <tbody>
    </tbody>
  </table>
</div>

<div class="panel-body" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Nombre(*):</label>
      <input class="form-control" type="hidden" name="idarticulo" id="idarticulo">
      <input class="form-control" type="text" name="nombre" id="nombre" maxlength="100" placeholder="Nombre" required>
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">status(almacen):</label>
      <input class="form-control" type="text" name="idcategoria" id="idcategoria" maxlength="250" placeholder="Categoria">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Stock</label>
      <input class="form-control" type="number" name="stock" id="stock"  required>
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Almacen</label>
      <input class="form-control" type="text" name="almacen" id="almacen" maxlength="256" placeholder="Almacen">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Imagen:</label>
      <input class="form-control" type="file" name="imagen" id="imagen">
      <input type="hidden" name="imagenactual" id="imagenactual">
      <img src="" alt="" width="50px" height="50px" id="imagenmuestra" onclick="enlargeImage()">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">UA</label>
      <input class="form-control" type="text" name="ua" id="ua" maxlength="250" placeholder="Ua">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Caducidad</label>
      <input class="form-control" type="text" name="caducidad" id="caducidad" maxlength="250" placeholder="Caducidad">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Unidad_medida</label>
      <input class="form-control" type="text" name="unidad_medida" id="unidad_medida" maxlength="250" placeholder="Unidad_medida">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Ubicaciones</label>
      <input class="form-control" type="text" name="ubicaciones" id="ubicaciones" maxlength="250" placeholder="Ubicaciones">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Clave:</label>
      <input class="form-control" type="text" name="codigo" id="codigo" placeholder="codigo del prodcuto" required>
      <button class="btn btn-success" type="button" onclick="generarbarcode()">Generar</button>
      <button class="btn btn-info" type="button" onclick="imprimir()">Imprimir</button>
      <div id="print">
        <svg id="barcode"></svg>
      </div>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Guardar</button>
      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>
  </form>
</div>
<!--fin centro-->
      </div>
      </div>
      </div>
    </section>
  </div>
<!-- Estilos mejorados -->
<style>
.box-tools {
    margin: 5px auto;
    padding: 20px;
    background: linear-gradient(145deg, #ffffff 0%, #f6f9fc 100%);
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.search-container {
    text-align: center;
    padding: 10px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

.search-title {
    color: #1a237e;
    font-size: 24px;
    margin-bottom: 20px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}

.input-group {
    width: 100%;
    margin: 0 auto;
    max-width: 700px;
}

.search-icon {
    background-color: #1a237e;
    color: white;
    border: none;
    padding: 0 20px;
    font-size: 20px;
}

.search-input {
    height: 55px;
    font-size: 18px;
    border: 2px solid #1a237e;
    border-left: none;
    box-shadow: none;
    transition: all 0.3s ease;
    padding: 0 20px;
}

.search-input:focus {
    border-color: #303f9f;
    box-shadow: 0 0 15px rgba(26,35,126,0.1);
}

.search-button {
    height: 55px;
    padding: 0 30px;
    font-size: 16px;
    font-weight: bold;
    background-color: #1a237e;
    border-color: #1a237e;
    color: white;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.search-button:hover {
    background-color: #303f9f;
    border-color: #303f9f;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(26,35,126,0.2);
}

.clear-button {
    height: 55px;
    padding: 0 30px;
    margin-left: 10px;
    font-size: 16px;
    background-color: #ef5350;
    border: none;
    color: white;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.clear-button:hover {
    background-color: #e53935;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239,83,80,0.2);
}

.search-container:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 25px rgba(0,0,0,0.12);
    transition: all 0.4s ease;
}

.fa-barcode {
    animation: pulse 2s infinite;
    font-size: 24px;
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .search-title {
        font-size: 20px;
    }
    
    .search-input, .search-button, .clear-button {
        height: 45px;
        font-size: 14px;
    }
    
    .search-icon {
        padding: 0 15px;
    }
    
    .fa-barcode {
        font-size: 20px;
    }
}
</style>
<!-- Agregar el JavaScript del buscador -->

<script>
$(document).ready(function() {
    var table = $('#tbllistado').DataTable();
    
    // Función de búsqueda exacta personalizada
    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex) {
            var searchValue = $('#searchInput').val().trim(); // Eliminamos espacios en blanco
            var clave = data[2].trim(); // El índice 2 corresponde a la columna "Clave"
            
            // Si el campo de búsqueda está vacío, mostramos todas las filas
            if (searchValue === '') {
                return true;
            }
            
            // Solo retornamos true si la clave es exactamente igual
            return clave === searchValue;
        }
    );
    
    // Evento de búsqueda al escribir
    $('#searchInput').on('keyup', function() {
        table.draw();
    });
    
    // Evento de búsqueda al hacer clic en el botón
    $('#searchButton').on('click', function() {
        table.draw();
    });
    
    // Evento de búsqueda al presionar Enter
    $('#searchInput').on('keypress', function(e) {
        if(e.which == 13) {
            e.preventDefault();
            table.draw();
        }
    });

    // Añadimos un botón para limpiar la búsqueda
    $('#searchInput').after(
        '<button class="btn btn-default" id="clearSearch" style="margin-left: 5px;">' +
        '<i class="fa fa-times"></i> Limpiar</button>'
    );

    $('#clearSearch').on('click', function() {
        $('#searchInput').val('');
        table.draw();
    });
});
</script>

<?php 
}else{
 require 'noacceso.php'; 
}
require 'footer.php'
 ?>
 <script src="../public/js/JsBarcode.all.min.js"></script>
 <script src="../public/js/jquery.PrintArea.js"></script>
 <script src="scripts/articulo.js"></script>
<?php 
}
ob_end_flush();
?>