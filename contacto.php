<?php
require_once "db.php";
$confirmacion = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mensaje = trim($_POST["mensaje"] ?? "");

    if ($mensaje !== "" && mb_strlen($mensaje) <= 500) {
        $sql = "INSERT INTO mensajes (mensaje) VALUES (:mensaje)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["mensaje" => $mensaje]);
        $confirmacion = "Gracias. Tu mensaje de convivencia se guardó.";
    } else {
        $confirmacion = "Escribe un mensaje de hasta 500 caracteres.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje de convivencia</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header><h1>Mensaje de convivencia</h1></header>
    <main>
        <section>
            <p>Escribe una idea general para promover el respeto. No incluyas nombres
            ni información privada ni describas casos reales.</p>

            <?php if ($confirmacion !== ""): ?>
                <p><?= htmlspecialchars($confirmacion, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>

            <form method="post">
                <label for="mensaje">Tu mensaje (máximo 500 caracteres):</label><br>
                <textarea id="mensaje" name="mensaje" maxlength="500"
                    rows="5" required></textarea><br><br>
                <button type="submit">Guardar mensaje</button>
            </form>
            <p><a href="index.php">Volver al inicio</a></p>
        </section>
    </main>
    <form>
        <label for="usuario-nombre">Coloca tu nombre de usuario:</label><br>
        <input type="text" id="usuario-nombre" name="usuario-nombre"><br>
        <label for="contraseña-usuario">Coloca tu contraseña:</label><br>
        <input type="text" id="contraseña-usuario" name="contraseña-usuario">
        <input type="submit" value="Submit">
    </form>

    <p>En algun momento haz vivido bullying:</p>

    <form>
        <input type="radio" id="Resp-SI" name="respuesta" value="SI">
        <label for="SI">SI</label><br>
        <input type="radio" id="Resp-No" name="respuesta" value="NO">
        <label for="Resp-No">NO</label><br>
        <input type="radio" id="Resp-no-seguro" name="respuesta" value="No lo se">
        <label for="Resp-no-seguro">No lo se</label>
    </form>
    
    <p>Por quien haz recibido bullying :</p>

    <form>
        <input type="checkbox" id="opc-1" name="opc-1" value="Familiar">
        <label for="opc-1"> un Familiar</label><br>
        <input type="checkbox" id="opc-2" name="opc-2" value="Amigo">
        <label for="opc-2"> un "AMIGO"</label><br>
        <input type="checkbox" id="opc-3" name="opc-3" value="Desconocido">
        <label for="opc-3"> un Desconocido</label>
        </form>
</body>
</html>
