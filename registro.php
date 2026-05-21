<?php

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'] ?? '';
    $edad = $_POST['edad'] ?? '';
    $interes1 = $_POST['interes1'] ?? '';
    $interes2 = $_POST['interes2'] ?? '';
    $interes3 = $_POST['interes3'] ?? '';
    $fecha_registro = date("Y-m-d H:i:s");

    $sql = "INSERT INTO usuarios (nombre, edad, interes1, interes2, interes3, fecha_registro)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    if ($stmt) {

        $stmt->bind_param("sissss", $nombre, $edad, $interes1, $interes2, $interes3, $fecha_registro);

        if ($stmt->execute()) {
            echo "Usuario registrado correctamente";
        } else {
            echo "Error al registrar: " . $conexion->error;
        }

        $stmt->close();

    } else {
        echo "Error en la preparación de la consulta: " . $conexion->error;
    }
}

?>
<br><button type="button" onclick="location.href='2index.html'">Registrarse</button>
<br><br><button type="button" onclick="location.href='index.html'">Explorador de universidades</button>