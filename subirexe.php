<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


    <form action="validar.php" method="post" enctype="multipart/form-data" name="form1" id="form1">

                    <div class="file-input text-center">
                        <input type="file" name="dataCliente" id="dataCliente " class="file-input__input"/>
                        <label class="file-input__label" for="file-input">
                        
                        <i class="zmdi zmdi-upload zmdi-hc-2x"></i>
                        <span>Elegir Archivo Excel</span>
                        </label>
                    </div>

                    <div class="text-center mt-5">
                        <input type="submit" name="subir" id=subir class="btn-enviar" value="Subir Excel"/>
                    </div>
                


    </form>
    
</body>
</html>