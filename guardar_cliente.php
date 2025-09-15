<?php
require_once("basedato/database.php");
$db = new database;
$con = $db->conectar();
session_start();

if (isset($_POST["validar"])) {
    $cedula = ($_POST['id_cliente']);
    $nombre = ($_POST['nombre']);
    $correo = ($_POST['correo']); 
    $cel = ($_POST['celular']);
    
    



    $sql = $con->prepare("SELECT * FROM clientes WHERE  id_cliente = ? OR celular= ?");
    $sql->execute([$cedula, $cel]);
    $fila = $sql->fetch(PDO::FETCH_ASSOC);
    

    
    if ($fila) {

        echo '<script>alert("Documento o usuario ya existen, por favor cambielos.");</script>';
        echo '<script>window.location="registro.php";</script>';
       
       
              
    }
    

    
    elseif ( ($cedula == "" ||  $nombre == ""  || $correo == "" ||  $cel == "") ) {
        
        echo '<script>alert("Existen datos vacíos, por favor complete todos los campos.");</script>';
        echo '<script>window.location="registro.php";</script>';
        
    }

        
    else{



        
      

        $insertSQL = $con->prepare("INSERT INTO clientes (id_cliente , nombre, correo, celular)
         VALUES (?, ?, ?, ?)");
        $resultado = $insertSQL->execute([$cedula, $nombre,$correo, $cel]); 

        
        echo '<script>alert("Registro exitoso.");</script>';
        echo '<script>window.location="registro.php";</script>';

        


    }

    
}
?>
