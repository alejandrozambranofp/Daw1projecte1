<?php
$codigo = isset($codigoError) ? (int)$codigoError : (isset($_GET['code']) ? (int)$_GET['code'] : 404);

$mensajes = [
    400 => ['titulo' => 'Petición incorrecta', 'desc' => 'Los datos enviados no tienen el formato esperado.'],
    401 => ['titulo' => 'No autenticado', 'desc' => 'Debes iniciar sesión para entrar en esta zona de Hyrule.'],
    403 => ['titulo' => 'Acceso denegado', 'desc' => 'No tienes permisos suficientes para cruzar esta puerta.'],
    404 => ['titulo' => 'Página no encontrada', 'desc' => 'Te has perdido en los Bosques Perdidos; esta ruta no existe.'],
    405 => ['titulo' => 'Método no permitido', 'desc' => 'La acción solicitada no está permitida sobre este recurso.'],
    500 => ['titulo' => 'Error interno del servidor', 'desc' => 'Algo ha fallado en la cocina de la taberna. Inténtalo de nuevo.']
];

$info = $mensajes[$codigo] ?? [
    'titulo' => 'Error HTTP ' . $codigo,
    'desc' => 'Ha ocurrido un problema inesperado al procesar tu petición.'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error <?= $codigo ?> | The Link's Recipe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="text-center p-4 p-md-5 border border-warning rounded shadow" style="max-width: 520px; background-color: #141a17;">
        <div class="display-1 fw-bold text-warning mb-2"><?= $codigo ?></div>
        <h2 class="fw-bold mb-3"><?= htmlspecialchars($info['titulo']) ?></h2>
        <p class="text-secondary mb-4"><?= htmlspecialchars($info['desc']) ?></p>
        <a href="/index.php" class="btn btn-warning fw-bold px-4 py-2">
            Volver al inicio
        </a>
    </div>
</body>
</html>