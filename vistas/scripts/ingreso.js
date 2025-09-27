$(function() {
    var oFileIn = document.getElementById('my_file_input');
    if (oFileIn.addEventListener) {
        oFileIn.addEventListener('change', filePicked, false);
    }
});

function filePicked(oEvent) {
    var oFile = oEvent.target.files[0];
    var reader = new FileReader();
    reader.onload = function(e) {
        var data = e.target.result;
        var cfb = XLS.CFB.read(data, { type: 'binary' });
        var wb = XLS.parse_xlscfb(cfb);
        wb.SheetNames.forEach(function(sheetName) {
            var data = XLS.utils.sheet_to_json(wb.Sheets[sheetName], { header: 1 });
            $.each(data, function(indexR, valueR) {
                var sRow = "<tr>";
                $.each(data[indexR], function(indexC, valueC) {
                    sRow += "<td>" + valueC + "</td>";
                });
                sRow += "</tr>";
                $("#my_file_output").append(sRow);
            });
        });
        $("#imgImport").css("display", "none");
    };
    reader.readAsBinaryString(oFile);
}

$('#btn_lectura').click(function() {
    var contador = 0;
    $('#my_file_output tr').each(function() {
        var d1 = $(this).find('td').eq(0).html();
        var d2 = $(this).find('td').eq(1).html();
        var d3 = $(this).find('td').eq(2).html();
        var d4 = $(this).find('td').eq(3).html();
        var d5 = $(this).find('td').eq(4).html();
        var d6 = $(this).find('td').eq(5).html();
        var d7 = $(this).find('td').eq(6).html();
        var d8 = $(this).find('td').eq(7).html();
        var d9 = $(this).find('td').eq(8).html();

        $.post('../ajax/ingreso.php', {
            d1: d1, d2: d2, d3: d3, d4: d4, d5: d5, d6: d6, d7: d7, d8: d8, d9: d9
        }, function(datos) {
            $('#respuesta').html(datos);
        });

        contador++;
        $('#contador').html("Se registraron " + contador + " registros correctamente.");
    });
});
