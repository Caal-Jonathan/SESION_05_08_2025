<?php

include("connection.php");

$con = connection();

$id = $_GET["id"];

$sql = "SELECT * FROM persona WHERE id='$id'";
$query = mysqli_query($con , $sql);
$row = mysqli_fetch_array($query);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow-sm">
        <div class="mb-4">
            <h3>Editar usuario</h3>
        </div>
        <div class="card-body">

        

            <form action="insertar_crud.php" method="post" class="row g-3">
                <input type="hidden" name="ID" value="<?=$row['ID'] ?>">
                <div class="col-md-3">
                    <input type="text" name="nombre" class="form-control" placeholder="NOMBRE" value="<?=$row['NOMBRE'] ?>">
                </div>
                <div class="col-md-3">
                    <input type="text" name="apellido" class="form-control" placeholder="APELLIDO" value="<?=$row['APELLIDO'] ?>">
                </div>
                <div class="col-md-3">
                    <input type="text" name="usuario" class="form-control" placeholder="USUARIO" value="<?=$row['USUARIO'] ?>">
                </div>
                <div class="col-md-3">
                    <input type="text" name="clave" class="form-control" placeholder="CLAVE" value="<?=$row['CLAVE'] ?>">
                </div>
                <div class="col-6">
                    <input type="submit" value="Editar usuario" class="btn btn-primary w-100">
                </div>
            </form>

        </div>
    </div>

   
</body>
</html>
