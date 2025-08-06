<?php  
include("connection.php");

$con = connection();
$sql = "SELECT * FROM persona";
$query = mysqli_query($con, $sql);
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
    <div class="card mb-4">
        <div class="card-header">
            <h4>Agregar Usuario</h4>
        </div>
        <div class="card-body">
            <form action="insert_crud.php" method="post" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="nombre" class="form-control" placeholder="NOMBRE">
                </div>
                <div class="col-md-3">
                    <input type="text" name="apellido" class="form-control" placeholder="APELLIDO">
                </div>
                <div class="col-md-3">
                    <input type="text" name="usuario" class="form-control" placeholder="USUARIO">
                </div>
                <div class="col-md-3">
                    <input type="text" name="clave" class="form-control" placeholder="CONTRASEÑA">
                </div>
                <div class="col-md-3">
                    <input type="text" name="email" class="form-control" placeholder="CORREO">
                </div>
                <div class="col-6">
                    <input type="submit" value="Agregar Usuario" class="btn btn-primary w-100">
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de usuarios -->
    <div class="card">
        <div class="card-header">
            <h4>Usuarios de la Tabla</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>NOMBRE</th>
                        <th>APELLIDO</th>
                        <th>USUARIO</th>
                        <th>CLAVE</th>
                        <th>CORREO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($query)): ?>
                    <tr>
                        <td><?= $row['ID'] ?></td>
                        <td><?= $row['NOMBRE'] ?></td>
                        <td><?= $row['APELLIDO'] ?></td>
                        <td><?= $row['USUARIO'] ?></td>
                        <td><?= $row['CLAVE'] ?></td>
                        <td><?= $row['EMAIL'] ?></td>

                        

                        <td> <a href="update.php?id=<?=$row['id'] ?>" class="btn btn-sm btn-warning">Editar</a></td>

                        <td> <a href="delete.php" class="btn btn-sm btn-danger">Eliminar</a></td>

                    </tr>


                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS (opcional si no usas componentes interactivos) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>