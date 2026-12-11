<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$opciones_si_no = ['Sí', 'No'];
$reglas_multiples = [
    'pregunta15' => ['Nunca', 'Rara vez', 'Algunas veces', 'Frecuentemente'],
    'pregunta16' => ['Verbal', 'Físico', 'Exclusión social', 'Cibernético'],
    'pregunta17' => ['Insultos o burlas', 'Agresiones físicas', 'Exclusión', 'Redes sociales'],
    'pregunta18' => ['Salón de clases', 'Patio o áreas comunes', 'Redes sociales', 'Fuera de la escuela'],
    'pregunta19' => ['Nunca', 'Rara vez', 'Algunas veces', 'Frecuentemente'],
    'pregunta20' => ['Querer sentirse superior', 'Presión de amigos', 'Problemas personales', 'Buscar llamar la atención'],
    'pregunta21' => ['Triste', 'Enojado', 'Asustado', 'Aislado'],
    'pregunta22' => ['Nada grave', 'Poco grave', 'Grave', 'Muy grave'],
    'pregunta23' => ['Muy fácil', 'Fácil', 'Difícil', 'Muy difícil'],
    'pregunta24' => ['Intervendría directamente', 'Avisaría a un adulto o profesor', 'Intentaría ayudar después', 'No haría nada'],
    'pregunta25' => ['Un amigo', 'Un familiar', 'Un profesor', 'Autoridades escolares'],
    'pregunta26' => ['Muy efectiva', 'Algo efectiva', 'Poco efectiva', 'Nada efectiva'],
    'pregunta27' => ['Hablar con los involucrados', 'Aplicar sanciones', 'Involucrar a los padres', 'Dar seguimiento al caso'],
    'pregunta28' => ['Campañas de concientización', 'Mayor vigilancia', 'Sanciones más estrictas', 'Talleres para estudiantes'],
    'pregunta29' => ['Mucho', 'Algo', 'Poco', 'Nada'],
    'pregunta30' => ['Ninguno', 'Poco', 'Moderado', 'Mucho'],
    'pregunta31' => ['Nada importante', 'Poco importante', 'Importante', 'Muy importante'],
];

$respuestas_limpias = [];

for ($i = 1; $i <= 31; $i++) {
    $campo = "pregunta$i";
    $valor = filter_input(INPUT_POST, $campo, FILTER_UNSAFE_RAW);
    $permitidas = ($i <= 14) ? $opciones_si_no : $reglas_multiples[$campo];

    if ($valor === null || !in_array($valor, $permitidas, true)) {
        die("Error de validación: La pregunta $i está vacía o fue alterada. <a href='encuesta.php'>Volver a la encuesta</a>");
    }

    $respuestas_limpias[$campo] = $valor;
}

$sql = "INSERT INTO encuestas (
    nombre, p1, p2, p3, p4, p5, p6, p7, p8, p9, p10,
    p11, p12, p13, p14, p15, p16, p17, p18, p19, p20,
    p21, p22, p23, p24, p25, p26, p27, p28, p29, p30, p31
) VALUES (
    :nombre, :p1, :p2, :p3, :p4, :p5, :p6, :p7, :p8, :p9, :p10,
    :p11, :p12, :p13, :p14, :p15, :p16, :p17, :p18, :p19, :p20,
    :p21, :p22, :p23, :p24, :p25, :p26, :p27, :p28, :p29, :p30, :p31
)";

$params = ['nombre' => $_SESSION['nombre'] ?? 'Anónimo'];
for ($i = 1; $i <= 31; $i++) {
    $params["p$i"] = $respuestas_limpias["pregunta$i"];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$nombre = htmlspecialchars($_SESSION['nombre'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias por participar!</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <header>
        <h1><strong>"Rompe el Silencio"</strong> Construyendo Entornos Seguros</h1>
    </header>

    <main class="contenedor-principal" style="text-align: center; padding: 40px 20px;">
        <section class="mensaje-gracias">
            <h2>
                <?php 
                if ($nombre !== '') {
                    echo "¡Muchas gracias, $nombre, por visualizar mi página y responder la encuesta!";
                } else {
                    echo "¡Muchas gracias por visualizar mi página y responder la encuesta!";
                }
                ?>
            </h2>
            <p>Tus <strong>31 respuestas</strong> han sido validadas y registradas correctamente. Tu participación es muy importante para fomentar la convivencia sana y prevenir el acoso escolar.</p>
            <br>
            <form action="index.php" method="get">
                <input type="submit" value="Volver al inicio">
            </form>
        </section>
    </main>

    <footer>
        <p>Iniciativa estudiantil para la prevención del acoso escolar y el fomento de la convivencia armónica.</p>
    </footer>
</body>
</html>