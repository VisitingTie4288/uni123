<?php

include("conexion.php");

$sql = "SELECT * FROM carreras";
$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_assoc($resultado)) {
    
    echo "Universidad " . $fila['universidad_id'] . "<br>";
    echo "Programas: " . $fila['nombre'] . "<br>";
    echo "Costos: " . $fila['costo'] . "<br>";
    echo "Requisitos: " . $fila['requisitos'] . "<br><br>";

}

?>
<br><button type="button" onclick="location.href='2index.html'">Registrarse</button><br>
<br><button type="button" onclick="location.href='index.html'">Explorador de universidades</button>