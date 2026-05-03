<?php

/* Crear uma pagina que al recibir
el arreglo asociativo muestre los 
datos ordenados en una lista o en una
tabla y posteriormente configurar la ruta */

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <!-- Crear uma pagina que al recibir
    el arreglo asociativo muestre los 
    datos ordenados en una lista o en una
    tabla y posteriormente configurar la ruta -->
        
    <h1>Hambre</h1>
    <ul>
        @foreach($hambre as $item)
            <li>{{ $item['nombre'] }} - ${{ $item['precio'] }}</li>
        @endforeach
    </ul>

</body>
</html>