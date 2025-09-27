<?php
// Activamos almacenamiento en el buffer
ob_start();
session_start();

// Verificamos si el usuario está logueado
if (!isset($_SESSION['nombre'])) {
    header("Location: login.html");
    exit;
}

require 'header.php';

if ($_SESSION['escritorio'] == 1) :
?>
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border text-center">
                        <h1 class="box-title" style="color:#2E8B57; font-size: 36px;">¡Bienvenido, <?php echo $_SESSION['nombre']; ?>!</h1>
                        <h3 style="color:#FF6347; font-size: 28px;">¡Estamos emocionados de tenerte de vuelta!</h3>



                        <center>
                                <img src="../files/usuarios/conej.png" alt="" width="30%" >
                            </center>

                        <!-- Carrusel de imágenes -->
                        <div id="imageCarousel" class="carousel slide" data-ride="carousel" data-interval="1000" style="margin-top: 10px;">
    <div class="carousel-inner">
        <div class="carousel-item false">  <!-- false   active-->
            <img src="../files/usuarios/merza.jpg" class="d-block w-50" alt="Imagen 1">
        </div>
        <div class="carousel-item">
            <img src="../files/usuarios/newco.png" class="d-block w-50" alt="Imagen 2">
        </div>
        <div class="carousel-item">
            <img src="../files/usuarios/conej.png" class="d-block w-50" alt="Imagen 3">
        </div>
    </div>
    <!-- Controles del carrusel -->
    <a class="carousel-control-prev" href="#imageCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Anterior</span>
    </a>
    <a class="carousel-control-next" href="#imageCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Siguiente</span>
    </a>
</div>

                        <!-- GIF animado -->
                        <div style="margin-top: 10px;">
                            <img src="../files/usuarios/fleb.gif" alt="GIF animado" class="img-fluid" style="max-width: 400px;">
                        </div>

                        <h1 style="color:#4682B4;">¿Qué deseas hacer?</h1>
                    </div>
                    <!-- box-header -->

                    <!-- Centro de opciones -->
                    <div class="panel-body">
                        <div class="row justify-content-center">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 mb-3">
                                <div class="small-box bg-aqua" style="border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); transition: transform 0.3s ease;">
                                    <div class="inner text-center">
                                        <h4 style="font-size: 20px; color: #fff;">VISUALIZAR TIPOS ALMACEN </h4>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-bag" style="font-size: 40px; color: #fff;"></i>
                                    </div>
                                    <a href="categoria.php" class="small-box-footer" style="color: #fff; background: #00bcd4; border-radius: 10px;">CATEGORIAS <i class="fa fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 mb-3">
                                <div class="small-box bg-green" style="border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); transition: transform 0.3s ease;">
                                    <div class="inner text-center">
                                        <h4 style="font-size: 20px; color: #fff;">BUSCAR PRODUCTOS</h4>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-search" style="font-size: 40px; color: #fff;"></i>
                                    </div>
                                    <a href="articulo.php" class="small-box-footer" style="color: #fff; background: #4caf50; border-radius: 10px;">BUSQUEDA <i class="fa fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                            <!--
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 mb-3">
                                <div class="small-box bg-yellow" style="border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); transition: transform 0.3s ease;">
                                    <div class="inner text-center">
                                        <h4 style="font-size: 20px; color: #fff;">ELIMINAR</h4>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-trash-b" style="font-size: 40px; color: #fff;"></i>
                                    </div>
                                    <a href="venta.php" class="small-box-footer" style="color: #fff; background: #ffeb3b; border-radius: 10px;">ELIMINAR <i class="fa fa-arrow-circle-right"></i></a>
                                </div>
                            </div>   -->



                        </div>
                    </div>
                    <!--fin centro-->
                </div>
            </div>
        </div>
    </section>
</div>
<?php 
else:
    require 'noacceso.php'; 
endif;

require 'footer.php';
?>
<script src="../public/js/Chart.bundle.min.js"></script>
<script src="../public/js/Chart.min.js"></script>
<script>
// Puedes agregar más scripts si es necesario
</script>
<?php 
ob_end_flush();
?>

