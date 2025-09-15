<?php
require_once("basedato/database.php");
$db = new database;
$con = $db->conectar();
session_start();

if (isset($_POST["validar"])) {

    // Recibir datos del formulario
    $marca = $_POST['marca'];
    $serial = $_POST['serial'];
    $id_cliente = $_POST['id_cliente'];

    // consulta
    $insertSQL = $con->prepare("INSERT INTO pc (marca, serial, id_cliente) 
    VALUES (?, ?, ?)");

    $resultado = $insertSQL->execute([$marca, $serial, $id_cliente]);

    if ($resultado) {
        echo '<script>alert(" PC registrado exitosamente.");</script>';
        echo '<script>window.location="registro.php";</script>';
    } else {
        echo '<script>alert(" Error al registrar el PC.");</script>';
    }

    // Redirigir de nuevo
    echo '<script>window.location="registro.php";</script>';
}
?>








