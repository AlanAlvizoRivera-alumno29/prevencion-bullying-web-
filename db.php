<?php
if (($_SERVER['HTTP_HOST'] ?? '') === 'localhost' || ($_SERVER['HTTP_HOST'] ?? '') === '127.0.0.1') {
    $host = "localhost";
    $usuario = "root";
    $contrasena = "";
    $base_datos = "prevencion_bullying";
} else {
    $host = "sql203.infinityfree.com";
    $usuario = "if0_43415809";
    $contrasena = "alanproyect";
    $base_datos = "if0_43415809_datos_paguina_web_AAR";
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$base_datos;charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit("No fue posible conectar con la base de datos.");
}
?>