<?php
require __DIR__ . '/../vendor/autoload.php';

use Proyecto\Utilidades;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto Examen</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <h1>Proyecto Web para Examen</h1>

    <div class="caja">
        <p><strong>Mensaje del sistema:</strong></p>
        <p><?= Utilidades::obtenerMensaje(); ?></p>
    </div>

    <div class="caja">
        <p><strong>Fecha actual generada con Carbon:</strong></p>
        <p><?= Utilidades::fechaActual(); ?></p>
    </div>

    <div class="caja">
        <p>Si ves esta página funcionando correctamente, nginx y PHP están bien configurados.</p>
    </div>

</body>
</html>
