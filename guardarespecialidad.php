<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Inserción de Especialidad</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeHolder="Ingresa Nombre">
            <input type="text" name="txtDes" placeHolder="Ingresa descripción">
            <select name="cbxIdEsc" id="">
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
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once 'conexion.php';
    if ($_POST) {
        $nom = $_POST['txtNom'];
        $des = $_POST['txtDes'];
        $idesc = $_POST['cbxIdEsc'];
        $sql = "insert into especialidad(nombre, descripcion, idescuela) values (:nom, :des, :idesc)";
        $ps = $cn->prepare($sql);
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':des', $des);
        $ps->bindParam(':idesc', $idesc);
        $ps->execute();
        header('location: cargarespecialidades.php');
    }
?>