<!-- recibe_excel_validando.php -->

<?php
require_once("basedato/database.php");
$db = new database;
$con = $db->conectar(); // <-- conexión PDO
session_start();

// Verificar si se ha subido un archivo
if (isset($_POST["validar"])) {
    $tipo     = $_FILES['dataCliente']['type'];
    $tamanio  = $_FILES['dataCliente']['size'];
    $archivotmp = $_FILES['dataCliente']['tmp_name'];
    $lineas   = file($archivotmp);

    $i = 0;
    $cantidad_registros = count($lineas);
    $cantidad_regist_agregados = 0;

    foreach ($lineas as $linea) {
        if ($i != 0) {
            $datos = explode(";", $linea);

            $documento = !empty($datos[0]) ? (int) trim(str_replace('"', '', $datos[0])) : 0;
            $nombre    = !empty($datos[1]) ? trim($datos[1]) : '';
            $correo    = !empty($datos[2]) ? trim($datos[2]) : '';
            $celular   = !empty($datos[3]) ? trim($datos[3]) : '';
        }

        if (!empty($celular)) {
            
            $check = $con->prepare("SELECT celular FROM clientes WHERE celular = ?");
            $check->execute([$celular]);
            $cant_duplicidad = $check->rowCount(); 

            // No existe Registro Duplicado
            if ($cant_duplicidad == 0) {
                
                $insertarData = $con->prepare("INSERT INTO clientes (nombre, correo, celular)
                                               VALUES (?, ?, ?)");
                $res = $insertarData->execute([$nombre, $correo, $celular]);

                if ($res) {
                    $cantidad_regist_agregados++;
                } else {
                    $errorInfo = $insertarData->errorInfo();
                    echo "Error al insertar: " . $errorInfo[2];
                }

            } else {
            
                $updateData = $con->prepare("UPDATE clientes SET
                        nombre = ?,
                        correo = ?,
                        celular = ?
                        WHERE celular = ?");
                $result_update = $updateData->execute([$nombre, $correo, $celular, $celular]);

                if (!$result_update) {
                    $errorInfo = $updateData->errorInfo();
                    echo "Error al actualizar: " . $errorInfo[2];
                }
            }
        }
        $i++;
    }
}    
?>

<script>
    alert("Se han agregado <?php echo $cantidad_regist_agregados; ?> registros nuevos.");
    window.location = "registro.php";
</script>
