<?php
require_once "db.php";
$confirmacion = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mensajeRaw = filter_input(INPUT_POST, "mensaje", FILTER_UNSAFE_RAW);
    $mensaje = trim((string) ($mensajeRaw ?? ""));

    if ($mensaje !== "" && mb_strlen($mensaje) <= 500) {
        $sql = "INSERT INTO mensajes (mensaje) VALUES (:mensaje)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":mensaje" => $mensaje]);
        $confirmacion = "Gracias. Tu mensaje se ha guardado anónimamente.";
    } else {
        $confirmacion = "Escribe un mensaje válido de hasta 500 caracteres.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BullyingFree - Desahógate</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="contacto.css">
</head>
<body>
<div class="layout-app">
    <aside class="menu-lateral">
        <div class="marca-sidebar">
            <img src="imagen3.webp" alt="Logo BullyingFree">
            <span>BullyingFree</span>
        </div>
        <a href="index.php" class="boton-menu">Inicio</a>
        <a href="tiposbullying.html" class="boton-menu">Tipos de bullying</a>
        <a href="encuesta.php" class="boton-menu">Encuesta / Formulario</a>
        <a href="testimoniobullying.html" class="boton-menu">Testimonio real</a>
        <a href="informacion.html" class="boton-menu">Información general</a>
        <a href="contacto.php" class="boton-menu activo">Tu lugar seguro !!</a>
    </aside>

    <div class="contenido-derecha">
        <header class="encabezado">
            <div>
                <h1>Desahógate</h1>
                <p>Envía un mensaje anónimo y expresa lo que sientes o necesitas compartir.</p>
            </div>
        </header>

        <main>
            <section class="tarjeta">
                <h2>Desahógate de forma anónima</h2>
                <p>Tu mensaje es anónimo. Procura no escribir tu nombre completo ni datos personales que puedan identificarte.</p>

                <?php if ($confirmacion !== ""): ?>
                    <p><strong><?= htmlspecialchars($confirmacion, ENT_QUOTES, "UTF-8") ?></strong></p>
                <?php endif; ?>

                <form method="post">
                    <div class="grupo-campo">
                        <label for="mensaje">Desahógate aquí (máximo 500 caracteres):</label>
                        <textarea id="mensaje" name="mensaje" class="textarea-desahogate" maxlength="500" rows="5" placeholder="Escribe aquí lo que quieres desahogar..." required></textarea>
                    </div>
                    <button type="submit" class="boton-enviar">Enviar mensaje anónimo</button>
                </form>
            </section>
        </main>

        <footer>
            <p>Proyecto escolar de prevención y convivencia - CBTis 49.</p>
            <p>Juntos podemos construir una escuela libre de bullying.</p>
        </footer>
    </div>
</div>
<script src="contacto.js"></script>
</body>
</html>