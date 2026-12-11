<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIDOS CONTRA EL ACOSO</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header> <!-- ENCABEZADO DE LA PAGINA -->
        <h1><strong>"Rompe el Silencio"</strong> Juntos por una Escuela Segura</h1>
        <div class="contenedor-imagen-header">
            <img src="imagen1.jpeg" alt="Imagen encabezado">
        </div>
        <p>Tu voz tiene poder. No estás solo.</p>
    </header>
    <main> <!-- ESTRUCTURA FUNDAMENTAL QUE VERA EL USUARIO EN LA PAGINA -->
        <div class="slogan motivador">
            <p>"La empatía transforma aulas; el silencio permite el daño." ¡Sé el cambio!</p>
            <img src="imagen2.jpg" alt="Slogan">
        </div>
        <aside class="objetivo">
            <h3>Objetivo</h3>
            <p>Crear conciencia en nuestra comunidad estudiantil para prevenir el acoso escolar, 
               fomentando el respeto, el apoyo mutuo y una convivencia en paz dentro y fuera del aula.
            </p>
        </aside>
        <section class="concepto"> <!-- SECCION PRINCIPAL DE INTRODUCCION -->
            <h2>¿Qué es el acoso escolar (bullying)?</h2>
            <p>Es cualquier agresión física, verbal, psicológica o digital que ocurre de forma repetida 
               entre estudiantes, donde existe un abuso de poder que daña el bienestar de la víctima.</p>
        </section>
        <section class="listas-daños"> <!-- SECCION DE DAÑOS CON LISTA UL -->
            <h2>Consecuencias del Acoso</h2>
            <div class="daño-victima">
                <h3>En quien lo sufre:</h3>
                <ul>
                    <li>Baja autoestima y aislamiento social.</li>
                    <li>Ansiedad, estrés y tristeza constante.</li>
                    <li>Bajo rendimiento y miedo a ir a la escuela.</li>
                    <li>Malestares físicos (dolor de cabeza, insomnio).</li>
                    <li>Dificultad para confiar en los demás.</li>
                </ul>
            </div>
            <div class="daño-agresor">
                <h3>En quien agrede:</h3>
                <p>La violencia también afecta su propio desarrollo:</p>
                <ul>
                    <li>Normaliza la agresión como forma de resolver problemas.</li>
                    <li>Falta de empatía y control de impulsos.</li>
                    <li>Problemas de conducta y rechazo social a futuro.</li>
                    <li>Bajo compromiso escolar y dificultad para seguir normas.</li>
                </ul>
            </div>
        </section>
        <aside class="ayuda">
            <h4>¿Necesitas ayuda?</h4>
            <p>Si vives o presencias acoso escolar, acércate a tus profesores o comunícate gratis:</p>
            <p><strong>1- Línea de Salud Mental:</strong> 392 923 5341</p>
            <p><strong>2- Atención al Acoso Escolar (DIF):</strong> 392 923 3822</p>
            <p><em>Hablar es el primer paso para detenerlo.</em></p>
        </aside>
        <div class="imagenes-cierre">
            <img src="imagen3.jpg" alt="Cierre">
        </div>
        <section class="conclusion">
            <p><em>"El respeto a los demás es el inicio de una verdadera convivencia." — Sé parte de la solución y detén el acoso.</em></p>
            <div class="imagen-final">
                <img src="imagen.jpeg" alt="Final">
            </div>
        </section>
        <section> <!-- SECCION DE CONCLUSION DEL TEMA -->
            <h2>Nuestro Compromiso</h2>
            <p>Escuchar, incluir y apoyar nos hace más fuertes. Construyamos juntos un entorno donde todos se sientan seguros.</p>
            <p><a href="contacto.php">Enviar un mensaje de apoyo o convivencia</a></p>
        </section>

        <section class="acceso-encuesta">
            <h2>Participa en nuestra encuesta</h2>
            <form action="encuesta.php" method="post"> 
                <label for="fname">Tu nombre:</label>
                <input type="text" id="fname" name="fname" 
                       minlength="2" maxlength="50" 
                       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" 
                       title="Ingresa solo letras y espacios (de 2 a 50 caracteres)" 
                       placeholder="Ej. María Pérez" required>
                <input type="submit" value="Comenzar">
            </form>
        </section>
    </main>
    <footer> <!-- PIE DE LA PAGINA -->
        <p>Iniciativa estudiantil por una cultura de paz y libre de acoso escolar.</p>
    </footer>
</body>
</html>