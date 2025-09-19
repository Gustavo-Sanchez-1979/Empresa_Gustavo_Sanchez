<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Clientes</title>
    <link rel="stylesheet" href="estilos.css">

</head>

<body>
    <div class="container">

          <h1>Listado de Clientes</h1>
          
          <?php
           // require_once __DIR__ . "/funciones.php";
           // $resultado = obtenerClientes();
           // if ($resultado && $resultado->num_rows > 0) {  
         
     // ahora usamos el arreglo $clientes de datos.php
           require_once __DIR__ . "/datos.php";   
           if (!empty($cliente)) {
    
            echo "<table>";
            echo "<thead>
                  <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Empresa</th>
                    <th>Domicilio</th>
                    <th>Ciudad</th>
                    <th>País</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                  </tr>
                  </thead>";
                
            echo "<tbody>";
          
           // while ($fila = $resultado->fetch_assoc()) 

           foreach ($cliente as $fila){

             echo "<tr>";
             echo "<td>" . htmlspecialchars($fila["nombre"]) . "</td>";
             echo "<td>" . htmlspecialchars($fila["apellido"]) . "</td>";
             echo "<td>" . htmlspecialchars($fila["empresa"]) . "</td>";
             echo "<td>" . htmlspecialchars($fila["domicilio"]) . "</td>";
             echo "<td>" . htmlspecialchars($fila["ciudad"]) . "</td>";
             echo "<td>" . htmlspecialchars($fila["pais"]) . "</td>";
             echo "<td>" . htmlspecialchars($fila["telefono"]) . "</td>";
             echo "<td>" . htmlspecialchars($fila["email"]) . "</td>";
             echo "</tr>";  
            }

            echo "</tbody>";
            echo "</table>";

            } else {
            echo "<div class='error-message'>No se encontraron registros en la tabla 'clientes'.</div>";
            }
          ?>

    </div>
    
</body>

</html>




