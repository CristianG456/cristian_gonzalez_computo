<?php
require_once("basedato/database.php");
$db = new database;
$con = $db->conectar();
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Formulario Registro | CAEC</title>
    <link rel="stylesheet" href="controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- Registro Usuario -->
    <div class="card shadow mb-5">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Registro Usuario</h4>
        <form action="tabla.php" method="POST" class="m-0">
            <button class="btn btn-danger rounded-pill px-4">
                <i class="bi bi-laptop "></i> Registros
            </button>
        </form>
    </div>
    <div class="card-body">
        <form method="POST" action="guardar_cliente.php" autocomplete="off">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="id_cliente" class="form-label">Documento</label>
                    <input type="text" class="form-control" name="id_cliente" id="id_cliente" placeholder="Digite Documento">
                </div>
                <div class="col-md-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Digite Nombre">
                </div>
                <div class="col-md-3">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="email" class="form-control" name="correo" id="correo" placeholder="Digite Correo">
                </div>
                <div class="col-md-3">
                    <label for="celular" class="form-label">Celular</label>
                    <input type="text" class="form-control" name="celular" id="celular" placeholder="Digite Celular">
                </div>
            </div>
            <button type="submit" name='validar' id='validar' class="btn btn-success">Registrar</button>
        </form>
    </div>
</div>


    <!-- Registro de un nuevo PC -->
    <div class="card shadow mb-5">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">Registrar un nuevo PC</h4>
        </div>
        <div class="card-body">
            <form action="guardar_pc.php" method="POST">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="marca" class="form-label">Marca</label>
                        <input type="text" class="form-control" name="marca" id="marca" required>
                    </div>
                    <div class="col-md-6">
                        <label for="serial" class="form-label">Serial</label>
                        <input type="number" class="form-control" name="serial" id="serial" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="cliente" class="form-label">Cliente</label>
                    <select class="form-select" name="id_cliente" id="cliente" required>
                        <option value="">Seleccione un cliente</option>
                        <?php
                        $query = $con->query("SELECT id_cliente, nombre FROM clientes");
                        while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='" . $row['id_cliente'] . "'>" . $row['id_cliente'] . " - " . $row['nombre'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name='validar' id='validar' class="btn btn-primary">Guardar PC</button>
            </form>
        </div>
    </div>

    <!-- Subir Excel -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Subir Archivo Excel</h4>
        </div>
        <div class="card-body">
            <form action="validar.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="dataCliente" class="form-label">Seleccionar archivo</label>
                    <input type="file" class="form-control" name="dataCliente" id="dataCliente" required>
                </div>
                <button type="submit" name="validar" id="validar" class="btn btn-warning">Subir Excel</button>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
