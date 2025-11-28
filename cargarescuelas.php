<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Módulo de Escuela</h1>
        <hr>
        <a href="guardarescuela.php">Crear Nuevo</a>
        <?php
            require_once 'conexion.php';
            $sql = "select * from escuela";
            $ps = $cn->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <td>Id</td>
                    <td>Nombre</td>
                    <td>Descripción</td>
                    <td>Modificar</td>
                    <td>Borrar</td>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($filas as $f){
                ?>
                <tr>
                    <td><?=$f[0]?></td>
                    <td><?=$f[1]?></td>
                    <td><?=$f[2]?></td>

                    <td><a href="modificarescuela.php?idesc=<?=$f[0]?>">Modificar</a></td>
                    <td><a href="borrarescuela.php?idesc=<?=$f[0]?>">Borrar</a></td>
                </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>