<?php
require_once("basedato/database.php");
$db = new database;
$con = $db->conectar();

// Consulta corregida con alias para el nombre
$sql = "SELECT 
            c.id_cliente, 
            c.nombre AS nombre_cliente, 
            c.correo, 
            c.celular,
            pc.id_pc, 
            pc.marca, 
            pc.serial
        FROM clientes c
        LEFT JOIN pc pc ON c.id_cliente = pc.id_cliente";

$sql = $con->prepare($sql);
$sql->execute();
$registros = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de Clientes y PCs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center">📋 Clientes con Computadores Registrados</h2>

  <div class="card shadow-lg">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>ID Cliente</th>
              <th>Nombre</th>
              <th>Correo</th>
              <th>Celular</th>
              <th>ID PC</th>
              <th>Marca</th>
              <th>Serial</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($registros): ?>
              <?php foreach ($registros as $row): ?>
                <tr>
                  <td class="text-center"><?= htmlspecialchars($row['id_cliente'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['nombre_cliente'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['correo'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['celular'] ?? '') ?></td>
                  <td class="text-center"><?= htmlspecialchars($row['id_pc'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['marca'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['serial'] ?? '') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted">No hay registros todavía</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
