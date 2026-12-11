<?php
$enviado = false;
$errores = [];
$remitente = '';
$grupo = '';
$mensaje = '';

// Valores crudos para conservar en caso de error
$val_nombre = '';
$val_grupo = '';
$val_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. RECIBIR entradas con filter_input()
    $raw_nombre  = filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW) ?? '';
    $raw_grupo   = filter_input(INPUT_POST, 'grupo', FILTER_UNSAFE_RAW) ?? '';
    $raw_mensaje = filter_input(INPUT_POST, 'mensaje', FILTER_UNSAFE_RAW) ?? '';

    $val_nombre  = trim($raw_nombre);
    $val_grupo   = trim($raw_grupo);
    $val_mensaje = trim($raw_mensaje);

    // 2. VALIDAR en PHP (formato, caracteres permitidos y límites de longitud)
    if ($val_nombre !== '') {
        if (mb_strlen($val_nombre) > 60) {
            $errores[] = "El nombre no debe exceder los 60 caracteres.";
        } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $val_nombre)) {
            $errores[] = "El nombre solo puede contener letras y espacios.";
        }
    }

    if ($val_grupo !== '') {
        if (mb_strlen($val_grupo) > 15) {
            $errores[] = "El grado y grupo no deben exceder los 15 caracteres.";
        } elseif (!preg_match('/^[0-9a-zA-Z°º\-\s]+$/u', $val_grupo)) {
            $errores[] = "El formato de grado y grupo contiene caracteres no permitidos.";
        }
    }

    if ($val_mensaje === '') {
        $errores[] = "El mensaje de convivencia es obligatorio y no puede estar en blanco.";
    } elseif (mb_strlen($val_mensaje) < 5 || mb_strlen($val_mensaje) > 500) {
        $errores[] = "El mensaje debe tener entre 5 y 500 caracteres.";
    }

    // 3. DECIDIR y 5. ESCAPAR antes de imprimir en HTML
    if (empty($errores)) {
        $nombre_final = ($val_nombre !== '') ? $val_nombre : 'Anónimo';
        $remitente = htmlspecialchars($nombre_final, ENT_QUOTES, 'UTF-8');
        $grupo     = htmlspecialchars($val_grupo, ENT_QUOTES, 'UTF-8');
        $mensaje   = htmlspecialchars($val_mensaje, ENT_QUOTES, 'UTF-8');
        $enviado   = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje de Convivencia Escolar</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <header>
        <h1><strong>"Rompe el Silencio"</strong> Construyendo Entornos Seguros</h1>
        <p>Comparte un mensaje de apoyo, respeto o convivencia sana</p>
    </header>

    <main>
        <?php if ($enviado): ?>
            <section class="mensaje-gracias">
                <h2>¡Gracias por compartir tu mensaje, <?php echo $remitente; ?><?php echo $grupo !== '' ? " ($grupo)" : ''; ?>!</h2>
                <p>Tu mensaje de convivencia ha sido recibido correctamente:</p>
                <blockquote style="background: #ffffff; padding: 15px; border-radius: 10px; border-left: 4px solid #764ba2; margin: 15px auto; max-width: 600px; font-style: italic;">
                    "<?php echo $mensaje; ?>"
                </blockquote>
                <p>Pequeñas palabras de empatía hacen una gran diferencia en nuestra escuela.</p>
                <br>
                <a href="index.php"><button type="button">Volver a la página principal</button></a>
            </section>
        <?php else: ?>
            <section>
                <h2>Enviar un mensaje general de convivencia</h2>
                <p>Escribe unas palabras de aliento, una reflexión sobre el respeto o una propuesta para mejorar la convivencia en nuestra comunidad estudiantil.</p>

                <?php if (!empty($errores)): ?>
                    <div style="background: #fde8e8; border-left: 5px solid #e02424; color: #9b1c1c; padding: 14px 18px; border-radius: 10px; margin-bottom: 18px;">
                        <strong>Por favor corrige los siguientes errores:</strong>
                        <ul style="margin-top: 6px; padding-left: 20px;">
                            <?php foreach ($errores as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="contacto.php" method="post">
                    <label for="nombre">Tu nombre (opcional):</label>
                    <input type="text" id="nombre" name="nombre" 
                           maxlength="60" 
                           pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]*"
                           title="Solo letras y espacios (máximo 60 caracteres)"
                           value="<?php echo htmlspecialchars($val_nombre, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Ej. Ana López (o déjalo en blanco para enviarlo anónimo)">

                    <label for="grupo">Grado y grupo (opcional):</label>
                    <input type="text" id="grupo" name="grupo" 
                           maxlength="15"
                           value="<?php echo htmlspecialchars($val_grupo, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Ej. 3°B">

                    <label for="mensaje">Tu mensaje de convivencia:</label>
                    <textarea id="mensaje" name="mensaje" rows="5" 
                              minlength="5" maxlength="500" required 
                              placeholder="Escribe aquí tu mensaje positivo o comentario (mínimo 5 caracteres)..."><?php echo htmlspecialchars($val_mensaje, ENT_QUOTES, 'UTF-8'); ?></textarea>

                    <input type="submit" value="Enviar mensaje">
                    <a href="index.php"><button type="button" style="background: #b99bd8;">Cancelar y volver</button></a>
                </form>
            </section>
        <?php endif; ?>
    </main>

    <footer>
        <p>Iniciativa estudiantil para la prevención del acoso escolar y el fomento de la convivencia armónica.</p>
    </footer>
</body>
</html>