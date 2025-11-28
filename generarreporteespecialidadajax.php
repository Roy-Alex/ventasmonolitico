<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <h1>Generar reporte de especialidad</h1>
    <hr>
    <select name="cbxIdEsc" id="cbxIdEsc" onchange="generarreporte()">
        <option value="0">Seleccion Escuela</option>
        <?php
            require_once 'conexion.php';
            $sql = 'select * from escuela';
            $ps = $cn->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
            foreach($filas as $f){
        ?>
        <option value="<?=$f[0]?>"><?=$f[1]?></option>
        <?php
            }
        ?>
    </select>
    <div id="res">

    </div>
</body>
</html>

<script>
    function generarreporte(){
        idesc = $('#cbxIdEsc').val();
        param ={idesc: idesc};
        $.ajax({
            url: 'reporteespecialidad.php',
            type: 'get',
            data: param,
            success:function(res){
                $('#res').html(res)}
        });
    }
</script>