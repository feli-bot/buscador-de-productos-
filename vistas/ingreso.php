

<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{


require 'header.php';

if ($_SESSION['compras']==1) {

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

<?php

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    <!-- Optional theme -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

    <!-- Latest compiled and minified JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
    <title>Importador de datos Excel a Mysql</title>
</head>
<script src="xlsx.js"></script>
<script src="jquery-1.9.1.js"></script>
<script language="JavaScript">
    var oFileIn;
    // Código JQuery
    $(function() {
        oFileIn = document.getElementById('my_file_input');
        if (oFileIn.addEventListener) {
            oFileIn.addEventListener('change', filePicked, false);
        }
    });

    // Método que hace el proceso de importar excel a html
    function filePicked(oEvent) {
        // Obtener el archivo del input
        var oFile = oEvent.target.files[0];
        var sFilename = oFile.name;
        // Crear un Archivo de Lectura HTML5
        var reader = new FileReader();

        // Leyendo los eventos cuando el archivo ha sido seleccionado
        reader.onload = function(e) {
            var data = e.target.result;
            var cfb = XLSX.CFB.read(data, {
                type: 'binary'
            });
            var wb = XLSX.parse_xlscfb(cfb);
            // Iterando sobre cada sheet
            wb.SheetNames.forEach(function(sheetName) {
                // Obtener la fila actual como CSV
                var sCSV = XLS.utils.make_csv(wb.Sheets[sheetName]);
                var data = XLS.utils.sheet_to_json(wb.Sheets[sheetName], {
                    header: 1
                });
                $.each(data, function(indexR, valueR) {
                    var sRow = "<tr>";
                    $.each(data[indexR], function(indexC, valueC) {
                        if (indexC === 0) { // Si es la primera columna
                            // Intenta procesar el valor como una fecha
                            if (typeof valueC === 'string' || typeof valueC === 'number') {
                                let date;

                                // Verificar si es un número de serie de Excel
                                if (!isNaN(valueC) && typeof valueC === 'number') {
                                    // Convertir número de serie Excel a fecha (base 1900)
                                    date = new Date((valueC - 25569) * 86400000); // 25569 es el número de serie de 1/1/1970 en Excel
                                } else {
                                    // Intentar interpretar el valor como fecha estándar
                                    date = new Date(valueC);
                                }

                                // Validar la fecha y formatearla
                                if (!isNaN(date.getTime())) {
                                    valueC = date.toISOString().split('T')[0]; // Formato: YYYY-MM-DD
                                } else {
                                    valueC = "prod sin fecha"; // Si no es una fecha válida
                                }
                            } else {
                                valueC = "prod sin fecha"; // Si no es un string o número
                            }
                        }
                        sRow = sRow + "<td>" + valueC + "</td>";
                    });
                    sRow = sRow + "</tr>";
                    $("#my_file_output").append(sRow);
                });
            });
            $("#imgImport").css("display", "none");
        };

        // Llamar al JS Para empezar a leer el archivo .. Se podría retrasar esto si se desea
        reader.readAsBinaryString(oFile);
    }
</script>

<body style="background-color:azure">
<div class="container-fluid">
    <center><h2><u>Importar datos</u></h2></center>
    <br>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <div class="panel panel-primary">
                <div class="panel-heading">Importador de datos</div>
                <div class="panel-body">
                    <div class="form-group">
                        <input type="file" id="my_file_input" class="form-control" />
                        <div id="imgImport">
                            <br>
                            <center>
                                <img src="merza.jpg" alt="" width="70%" >
                            </center>
                        </div>
                        <br>
                        <div class="table table-responsive">
                            <table id='my_file_output' border=""
                                   class="table table-bordered table-condensed table-striped"></table>
                        </div>
                        <button id="btn_lectura" class="btn btn-info">Registrar Datos</button>
                        <a href="index.php" class="btn btn-default ">Cancelar</a>
                        <p id="respuesta">

                        </p>
                        <p id="contador">

                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>
</div>



<script>
    $('#btn_lectura').click(function () {
        valores = new Array(); // Array para almacenar todos los registros

        var contador = 0;
        // Recorrer las filas de la tabla y almacenar los datos
        $('#my_file_output tr').each(function () {
            var d1 = $(this).find('td').eq(0).html();
            var d2 = $(this).find('td').eq(1).html();
            var d3 = $(this).find('td').eq(2).html();
            var d4 = $(this).find('td').eq(3).html();
            var d5 = $(this).find('td').eq(4).html();
            var d6 = $(this).find('td').eq(5).html();
            var d7 = $(this).find('td').eq(6).html();
            var d8 = $(this).find('td').eq(7).html();
        
            // Almacenamos los datos de cada fila en un array
            valor = new Array(d1, d2, d3, d4, d5, d6, d7, d8);
            valores.push(valor);

            contador = contador + 1;
            $('#contador').html("Se registraron " + contador + " registros correctamente.");
        });

        // Dividir los datos en lotes de 1000
        var batchSize = 1000; // Definimos el tamaño del lote
        var totalBatches = Math.ceil(valores.length / batchSize); // Calculamos la cantidad de lotes

        // Enviar los lotes uno por uno
        for (var i = 0; i < totalBatches; i++) {
            var batchData = valores.slice(i * batchSize, (i + 1) * batchSize); // Extraemos el lote correspondiente

            // Enviar el lote de datos al servidor
            $.post('insertar.php', {batchData: batchData}, function (datos) {
                $('#respuesta').html(datos);
            });
        }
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

