<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Recibir con filter_input()
    $raw_fname = filter_input(INPUT_POST, 'fname', FILTER_UNSAFE_RAW);
    $fname_limpio = trim($raw_fname ?? '');

    // 2. Validar en servidor (longitud y caracteres permitidos)
    if ($fname_limpio !== '' && mb_strlen($fname_limpio) >= 2 && mb_strlen($fname_limpio) <= 50 && preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $fname_limpio)) {
        $_SESSION['nombre'] = $fname_limpio;
    } else {
        die("Error de validación: El nombre ingresado no es válido (debe tener entre 2 y 50 letras). <a href='index.php'>Volver al inicio</a>");
    }
}

// 5. Escapar antes de imprimir en HTML
$nombre = htmlspecialchars($_SESSION['nombre'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta sobre el bullying</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <header>
        <h1><strong>"Rompe el Silencio"</strong> Encuesta Estudiantil</h1>
    </header>

    <main class="contenedor-principal">
        <h1>Encuesta sobre el bullying</h1>
        <?php if ($nombre !== ''): ?>
            <p><strong>Hola, <?php echo $nombre; ?>.</strong> Por favor responde todas las siguientes preguntas:</p>
        <?php endif; ?>

        <form action="gracias.php" method="post">

            <p>1. ¿Sabes identificar qué situaciones pueden considerarse bullying?</p>
            <input type="radio" id="p1_si" name="pregunta1" value="Sí" required>
            <label for="p1_si">Sí</label>
            <input type="radio" id="p1_no" name="pregunta1" value="No">
            <label for="p1_no">No</label>

            <p>2. ¿Has presenciado bullying dentro de tu escuela?</p>
            <input type="radio" id="p2_si" name="pregunta2" value="Sí" required>
            <label for="p2_si">Sí</label>
            <input type="radio" id="p2_no" name="pregunta2" value="No">
            <label for="p2_no">No</label>

            <p>3. ¿Alguna vez has sido víctima de bullying?</p>
            <input type="radio" id="p3_si" name="pregunta3" value="Sí" required>
            <label for="p3_si">Sí</label>
            <input type="radio" id="p3_no" name="pregunta3" value="No">
            <label for="p3_no">No</label>

            <p>4. ¿Has presenciado bullying relacionado con la situación económica de una persona?</p>
            <input type="radio" id="p4_si" name="pregunta4" value="Sí" required>
            <label for="p4_si">Sí</label>
            <input type="radio" id="p4_no" name="pregunta4" value="No">
            <label for="p4_no">No</label>

            <p>5. ¿Has visto que se utilicen redes sociales para molestar o humillar a alguien?</p>
            <input type="radio" id="p5_si" name="pregunta5" value="Sí" required>
            <label for="p5_si">Sí</label>
            <input type="radio" id="p5_no" name="pregunta5" value="No">
            <label for="p5_no">No</label>

            <p>6. ¿Consideras que el bullying en redes sociales puede ser tan dañino como el bullying presencial?</p>
            <input type="radio" id="p6_si" name="pregunta6" value="Sí" required>
            <label for="p6_si">Sí</label>
            <input type="radio" id="p6_no" name="pregunta6" value="No">
            <label for="p6_no">No</label>

            <p>7. ¿Crees que una broma puede convertirse en bullying cuando se vuelve repetitiva?</p>
            <input type="radio" id="p7_si" name="pregunta7" value="Sí" required>
            <label for="p7_si">Sí</label>
            <input type="radio" id="p7_no" name="pregunta7" value="No">
            <label for="p7_no">No</label>

            <p>8. ¿Consideras que las víctimas de bullying suelen tener dificultades para pedir ayuda?</p>
            <input type="radio" id="p8_si" name="pregunta8" value="Sí" required>
            <label for="p8_si">Sí</label>
            <input type="radio" id="p8_no" name="pregunta8" value="No">
            <label for="p8_no">No</label>

            <p>9. ¿Sabrías con quién acudir en tu escuela si sufrieras bullying?</p>
            <input type="radio" id="p9_si" name="pregunta9" value="Sí" required>
            <label for="p9_si">Sí</label>
            <input type="radio" id="p9_no" name="pregunta9" value="No">
            <label for="p9_no">No</label>

            <p>10. ¿Crees que las autoridades escolares toman en serio las denuncias de bullying?</p>
            <input type="radio" id="p10_si" name="pregunta10" value="Sí" required>
            <label for="p10_si">Sí</label>
            <input type="radio" id="p10_no" name="pregunta10" value="No">
            <label for="p10_no">No</label>

            <p>11. ¿Te sentirías cómodo/a denunciando un caso de bullying?</p>
            <input type="radio" id="p11_si" name="pregunta11" value="Sí" required>
            <label for="p11_si">Sí</label>
            <input type="radio" id="p11_no" name="pregunta11" value="No">
            <label for="p11_no">No</label>

            <p>12. ¿Has permanecido callado/a al presenciar bullying para evitar problemas?</p>
            <input type="radio" id="p12_si" name="pregunta12" value="Sí" required>
            <label for="p12_si">Sí</label>
            <input type="radio" id="p12_no" name="pregunta12" value="No">
            <label for="p12_no">No</label>

            <p>13. ¿Crees que hablar sobre bullying en la escuela ayuda a prevenirlo?</p>
            <input type="radio" id="p13_si" name="pregunta13" value="Sí" required>
            <label for="p13_si">Sí</label>
            <input type="radio" id="p13_no" name="pregunta13" value="No">
            <label for="p13_no">No</label>

            <p>14. ¿Consideras que tu escuela cuenta con medidas suficientes para prevenir el bullying?</p>
            <input type="radio" id="p14_si" name="pregunta14" value="Sí" required>
            <label for="p14_si">Sí</label>
            <input type="radio" id="p14_no" name="pregunta14" value="No">
            <label for="p14_no">No</label>

            <p>15. ¿Con qué frecuencia has presenciado bullying en tu escuela?</p>
            <input type="radio" id="p15_1" name="pregunta15" value="Nunca" required>
            <label for="p15_1">Nunca</label>
            <input type="radio" id="p15_2" name="pregunta15" value="Rara vez">
            <label for="p15_2">Rara vez</label>
            <input type="radio" id="p15_3" name="pregunta15" value="Algunas veces">
            <label for="p15_3">Algunas veces</label>
            <input type="radio" id="p15_4" name="pregunta15" value="Frecuentemente">
            <label for="p15_4">Frecuentemente</label>

            <p>16. ¿Qué tipo de bullying has visto con mayor frecuencia?</p>
            <input type="radio" id="p16_1" name="pregunta16" value="Verbal" required>
            <label for="p16_1">Verbal</label>
            <input type="radio" id="p16_2" name="pregunta16" value="Físico">
            <label for="p16_2">Físico</label>
            <input type="radio" id="p16_3" name="pregunta16" value="Exclusión social">
            <label for="p16_3">Exclusión social</label>
            <input type="radio" id="p16_4" name="pregunta16" value="Cibernético">
            <label for="p16_4">Cibernético</label>

            <p>17. ¿Qué tipo de agresión consideras más común entre adolescentes?</p>
            <input type="radio" id="p17_1" name="pregunta17" value="Insultos o burlas" required>
            <label for="p17_1">Insultos o burlas</label>
            <input type="radio" id="p17_2" name="pregunta17" value="Agresiones físicas">
            <label for="p17_2">Agresiones físicas</label>
            <input type="radio" id="p17_3" name="pregunta17" value="Exclusión">
            <label for="p17_3">Exclusión</label>
            <input type="radio" id="p17_4" name="pregunta17" value="Redes sociales">
            <label for="p17_4">Redes sociales</label>

            <p>18. ¿Dónde consideras que ocurre más frecuentemente el bullying?</p>
            <input type="radio" id="p18_1" name="pregunta18" value="Salón de clases" required>
            <label for="p18_1">Salón de clases</label>
            <input type="radio" id="p18_2" name="pregunta18" value="Patio o áreas comunes">
            <label for="p18_2">Patio o áreas comunes</label>
            <input type="radio" id="p18_3" name="pregunta18" value="Redes sociales">
            <label for="p18_3">Redes sociales</label>
            <input type="radio" id="p18_4" name="pregunta18" value="Fuera de la escuela">
            <label for="p18_4">Fuera de la escuela</label>

            <p>19. ¿Qué tan frecuente crees que ocurre el bullying por redes sociales?</p>
            <input type="radio" id="p19_1" name="pregunta19" value="Nunca" required>
            <label for="p19_1">Nunca</label>
            <input type="radio" id="p19_2" name="pregunta19" value="Rara vez">
            <label for="p19_2">Rara vez</label>
            <input type="radio" id="p19_3" name="pregunta19" value="Algunas veces">
            <label for="p19_3">Algunas veces</label>
            <input type="radio" id="p19_4" name="pregunta19" value="Frecuentemente">
            <label for="p19_4">Frecuentemente</label>

            <p>20. ¿Cuál crees que es una de las principales razones por las que alguien hace bullying?</p>
            <input type="radio" id="p20_1" name="pregunta20" value="Querer sentirse superior" required>
            <label for="p20_1">Querer sentirse superior</label>
            <input type="radio" id="p20_2" name="pregunta20" value="Presión de amigos">
            <label for="p20_2">Presión de amigos</label>
            <input type="radio" id="p20_3" name="pregunta20" value="Problemas personales">
            <label for="p20_3">Problemas personales</label>
            <input type="radio" id="p20_4" name="pregunta20" value="Buscar llamar la atención">
            <label for="p20_4">Buscar llamar la atención</label>

            <p>21. ¿Cómo crees que se siente principalmente una persona que sufre bullying?</p>
            <input type="radio" id="p21_1" name="pregunta21" value="Triste" required>
            <label for="p21_1">Triste</label>
            <input type="radio" id="p21_2" name="pregunta21" value="Enojado">
            <label for="p21_2">Enojado/a</label>
            <input type="radio" id="p21_3" name="pregunta21" value="Asustado">
            <label for="p21_3">Asustado/a</label>
            <input type="radio" id="p21_4" name="pregunta21" value="Aislado">
            <label for="p21_4">Aislado/a</label>

            <p>22. ¿Qué tan grave consideras el bullying?</p>
            <input type="radio" id="p22_1" name="pregunta22" value="Nada grave" required>
            <label for="p22_1">Nada grave</label>
            <input type="radio" id="p22_2" name="pregunta22" value="Poco grave">
            <label for="p22_2">Poco grave</label>
            <input type="radio" id="p22_3" name="pregunta22" value="Grave">
            <label for="p22_3">Grave</label>
            <input type="radio" id="p22_4" name="pregunta22" value="Muy grave">
            <label for="p22_4">Muy grave</label>

            <p>23. ¿Qué tan fácil crees que es identificar un caso de bullying?</p>
            <input type="radio" id="p23_1" name="pregunta23" value="Muy fácil" required>
            <label for="p23_1">Muy fácil</label>
            <input type="radio" id="p23_2" name="pregunta23" value="Fácil">
            <label for="p23_2">Fácil</label>
            <input type="radio" id="p23_3" name="pregunta23" value="Difícil">
            <label for="p23_3">Difícil</label>
            <input type="radio" id="p23_4" name="pregunta23" value="Muy difícil">
            <label for="p23_4">Muy difícil</label>

            <p>24. ¿Qué harías si presenciaras un caso de bullying?</p>
            <input type="radio" id="p24_1" name="pregunta24" value="Intervendría directamente" required>
            <label for="p24_1">Intervendría directamente</label>
            <input type="radio" id="p24_2" name="pregunta24" value="Avisaría a un adulto o profesor">
            <label for="p24_2">Avisaría a un adulto o profesor</label>
            <input type="radio" id="p24_3" name="pregunta24" value="Intentaría ayudar después">
            <label for="p24_3">Intentaría ayudar después</label>
            <input type="radio" id="p24_4" name="pregunta24" value="No haría nada">
            <label for="p24_4">No haría nada</label>

            <p>25. ¿A quién acudirías primero si fueras víctima de bullying?</p>
            <input type="radio" id="p25_1" name="pregunta25" value="Un amigo" required>
            <label for="p25_1">Un amigo</label>
            <input type="radio" id="p25_2" name="pregunta25" value="Un familiar">
            <label for="p25_2">Un familiar</label>
            <input type="radio" id="p25_3" name="pregunta25" value="Un profesor">
            <label for="p25_3">Un profesor</label>
            <input type="radio" id="p25_4" name="pregunta25" value="Autoridades escolares">
            <label for="p25_4">Autoridades escolares</label>

            <p>26. ¿Qué tan efectiva crees que es la intervención de los profesores?</p>
            <input type="radio" id="p26_1" name="pregunta26" value="Muy efectiva" required>
            <label for="p26_1">Muy efectiva</label>
            <input type="radio" id="p26_2" name="pregunta26" value="Algo efectiva">
            <label for="p26_2">Algo efectiva</label>
            <input type="radio" id="p26_3" name="pregunta26" value="Poco efectiva">
            <label for="p26_3">Poco efectiva</label>
            <input type="radio" id="p26_4" name="pregunta26" value="Nada efectiva">
            <label for="p26_4">Nada efectiva</label>

            <p>27. ¿Qué debería hacer principalmente una escuela ante un caso de bullying?</p>
            <input type="radio" id="p27_1" name="pregunta27" value="Hablar con los involucrados" required>
            <label for="p27_1">Hablar con los involucrados</label>
            <input type="radio" id="p27_2" name="pregunta27" value="Aplicar sanciones">
            <label for="p27_2">Aplicar sanciones</label>
            <input type="radio" id="p27_3" name="pregunta27" value="Involucrar a los padres">
            <label for="p27_3">Involucrar a los padres</label>
            <input type="radio" id="p27_4" name="pregunta27" value="Dar seguimiento al caso">
            <label for="p27_4">Dar seguimiento al caso</label>

            <p>28. ¿Qué medida crees que ayudaría más a prevenir el bullying?</p>
            <input type="radio" id="p28_1" name="pregunta28" value="Campañas de concientización" required>
            <label for="p28_1">Campañas de concientización</label>
            <input type="radio" id="p28_2" name="pregunta28" value="Mayor vigilancia">
            <label for="p28_2">Mayor vigilancia</label>
            <input type="radio" id="p28_3" name="pregunta28" value="Sanciones más estrictas">
            <label for="p28_3">Sanciones más estrictas</label>
            <input type="radio" id="p28_4" name="pregunta28" value="Talleres para estudiantes">
            <label for="p28_4">Talleres para estudiantes</label>

            <p>29. ¿Crees que los amigos influyen en que alguien participe en bullying?</p>
            <input type="radio" id="p29_1" name="pregunta29" value="Mucho" required>
            <label for="p29_1">Mucho</label>
            <input type="radio" id="p29_2" name="pregunta29" value="Algo">
            <label for="p29_2">Algo</label>
            <input type="radio" id="p29_3" name="pregunta29" value="Poco">
            <label for="p29_3">Poco</label>
            <input type="radio" id="p29_4" name="pregunta29" value="Nada">
            <label for="p29_4">Nada</label>

            <p>30. ¿Qué impacto crees que puede tener el bullying en los estudios?</p>
            <input type="radio" id="p30_1" name="pregunta30" value="Ninguno" required>
            <label for="p30_1">Ninguno</label>
            <input type="radio" id="p30_2" name="pregunta30" value="Poco">
            <label for="p30_2">Poco</label>
            <input type="radio" id="p30_3" name="pregunta30" value="Moderado">
            <label for="p30_3">Moderado</label>
            <input type="radio" id="p30_4" name="pregunta30" value="Mucho">
            <label for="p30_4">Mucho</label>

            <p>31. ¿Qué tan importante consideras realizar campañas contra el bullying en tu escuela?</p>
            <input type="radio" id="p31_1" name="pregunta31" value="Nada importante" required>
            <label for="p31_1">Nada importante</label>
            <input type="radio" id="p31_2" name="pregunta31" value="Poco importante">
            <label for="p31_2">Poco importante</label>
            <input type="radio" id="p31_3" name="pregunta31" value="Importante">
            <label for="p31_3">Importante</label>
            <input type="radio" id="p31_4" name="pregunta31" value="Muy importante">
            <label for="p31_4">Muy importante</label>

            <br><br>
            <input type="submit" value="Enviar encuesta">

        </form>
    </main>

    <footer>
        <p>Iniciativa estudiantil para la prevención del acoso escolar y el fomento de la convivencia armónica.</p>
    </footer>
</body>
</html>