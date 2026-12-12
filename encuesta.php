<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json; charset=UTF-8");
    require_once "db.php";

    $correoRaw = filter_input(INPUT_POST, "correoGmail", FILTER_UNSAFE_RAW);
    $contrasenaRaw = filter_input(INPUT_POST, "contrasena", FILTER_UNSAFE_RAW);
    $gradoRaw = filter_input(INPUT_POST, "grado", FILTER_UNSAFE_RAW);
    $edadRaw = filter_input(INPUT_POST, "edad", FILTER_UNSAFE_RAW);

    $correo = strtolower(trim((string) ($correoRaw ?? "")));
    $contrasena = (string) ($contrasenaRaw ?? "");
    $grado = trim((string) ($gradoRaw ?? ""));
    $edad = filter_var($edadRaw, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 12, "max_range" => 20]
    ]);

    if (!preg_match('/^[a-z0-9._%+\-]+@gmail\.com$/', $correo)) {
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "Ingresa un correo válido terminado en @gmail.com."]);
        exit;
    }

    $usuarioGmail = explode("@", $correo)[0];
    if (
        strlen($usuarioGmail) < 6 ||
        str_starts_with($usuarioGmail, ".") ||
        str_ends_with($usuarioGmail, ".") ||
        str_contains($usuarioGmail, "..")
    ) {
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "El nombre de usuario de Gmail no tiene un formato válido."]);
        exit;
    }

    if (mb_strlen($contrasena) < 6) {
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "La contraseña debe tener al menos 6 caracteres."]);
        exit;
    }

    if ($grado === "" || mb_strlen($grado) > 50 || $edad === false) {
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "Completa grado/grupo y una edad válida."]);
        exit;
    }

    $respuestas = [];
    for ($i = 1; $i <= 26; $i++) {
        $clave = "p" . $i;
        $valorRaw = filter_input(INPUT_POST, $clave, FILTER_UNSAFE_RAW);
        $valor = is_string($valorRaw) ? $valorRaw : "";
        if ($valor !== "Si" && $valor !== "No") {
            http_response_code(400);
            echo json_encode(["ok" => false, "mensaje" => "Falta responder la pregunta {$i}."]);
            exit;
        }
        $respuestas[$clave] = $valor;
    }

    try {
        $pdo->beginTransaction();

        $stmtBuscar = $pdo->prepare("SELECT id, contrasena_hash FROM usuarios WHERE correo_gmail = :correo LIMIT 1");
        $stmtBuscar->execute([":correo" => $correo]);
        $usuario = $stmtBuscar->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            if (!password_verify($contrasena, $usuario["contrasena_hash"])) {
                $pdo->rollBack();
                http_response_code(401);
                echo json_encode(["ok" => false, "mensaje" => "La contraseña no coincide con este correo Gmail."]);
                exit;
            }
            $usuarioId = (int) $usuario["id"];
        } else {
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $stmtInsertUsuario = $pdo->prepare(
                "INSERT INTO usuarios (correo_gmail, contrasena_hash) VALUES (:correo_gmail, :contrasena_hash)"
            );
            $stmtInsertUsuario->execute([
                ":correo_gmail" => $correo,
                ":contrasena_hash" => $hash
            ]);
            $usuarioId = (int) $pdo->lastInsertId();
        }

        $columnas = ["usuario_id", "correo_gmail", "grado", "edad"];
        $placeholders = [":usuario_id", ":correo_gmail", ":grado", ":edad"];
        $params = [
            ":usuario_id" => $usuarioId,
            ":correo_gmail" => $correo,
            ":grado" => $grado,
            ":edad" => $edad
        ];

        for ($i = 1; $i <= 26; $i++) {
            $col = "p" . $i;
            $columnas[] = $col;
            $placeholders[] = ":" . $col;
            $params[":" . $col] = $respuestas[$col];
        }

        $sqlEncuesta = "INSERT INTO encuestas (" . implode(", ", $columnas) . ") VALUES (" . implode(", ", $placeholders) . ")";
        $stmtEncuesta = $pdo->prepare($sqlEncuesta);
        $stmtEncuesta->execute($params);

        $pdo->commit();
        echo json_encode(["ok" => true, "mensaje" => "Usuario y encuesta guardados correctamente."]);
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        http_response_code(500);
        echo json_encode(["ok" => false, "mensaje" => "Error al guardar en la base de datos."]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BullyingFree - Encuesta</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="layout-app">

    <aside class="menu-lateral">

        <div class="marca-sidebar">
            <img src="imagen3.webp" alt="Logo BullyingFree">
            <span>BullyingFree</span>
        </div>

        <a href="index.php" class="boton-menu">Inicio</a>

        <a href="tiposbullying.html" class="boton-menu">
            Tipos de bullying
        </a>

        <a href="encuesta.php" class="boton-menu activo">
            Encuesta / Formulario
        </a>

        <a href="testimoniobullying.html" class="boton-menu">
            Testimonio real
        </a>

        <a href="informacion.html" class="boton-menu">
            Información general
        </a>

        <a href="contacto.php" class="boton-menu">
            Tu lugar seguro !!
        </a>

    </aside>

    <div class="contenido-derecha">

        <header class="encabezado">
            <div>
                <h1>Encuesta contra el bullying</h1>
                <p>
                    Tu opinión importa. Responde con sinceridad
                    y ayúdanos a construir una escuela con más respeto.
                </p>
            </div>
        </header>

        <main>

            <form id="formEncuesta" action="encuesta.php" method="post">

                <!-- PASO 1 -->
                <section class="tarjeta" id="seccion-datos">

                    <h2>Paso 1 de 2: Datos del estudiante</h2>

                    <div class="grupo-campo">
                        <label for="correoGmail">Correo Gmail:</label>
                        <input type="email" id="correoGmail" name="correoGmail"
                               placeholder="ejemplo@gmail.com"
                               required>
                    </div>

                    <div class="grupo-campo">
                        <label for="contrasena">Contraseña:</label>
                        <div class="campo-password">
                            <input type="password" id="contrasena" name="contrasena"
                                   placeholder="Escribe tu contraseña"
                                   minlength="6"
                                   required>
                            <button type="button" id="btnTogglePassword" class="btn-ver-password"
                                    aria-label="Mostrar u ocultar contraseña" title="Mostrar u ocultar contraseña">
                                <svg id="iconoOjo" viewBox="0 0 24 24" width="20" height="20" fill="none"
                                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                    <line x1="1" y1="1" x2="23" y2="23"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="grupo-campo">
                        <label for="grado">Grado y Grupo:</label>
                        <input type="text" id="grado" name="grado"
                               placeholder="Ej. 5° E" maxlength="50" required>
                    </div>

                    <div class="grupo-campo">
                        <label for="edad">Edad:</label>
                        <input type="number" id="edad" name="edad"
                               min="12" max="20"
                               placeholder="Ej. 17" required>
                    </div>

                    <button type="button" class="boton-enviar"
                            id="btnSiguiente">
                        Siguiente
                    </button>

                </section>

                <!-- PASO 2 -->
                <section class="tarjeta" id="seccion-preguntas"
                         style="display: none;">

                    <h2>Paso 2 de 2: Cuestionario de convivencia</h2>

                    <div id="lista-preguntas"></div>

                    <div id="alertaErrorEncuesta" role="alert"
                         style="display:none; margin-top:16px; padding:12px 14px; border-radius:8px; background:#fde8e8; color:#9b1c1c; border:1px solid #f8b4b4;">
                    </div>

                    <div style="display:flex; gap:15px; margin-top:20px; flex-wrap:wrap;">

                        <button type="button" class="boton-enviar"
                                style="background-color:#9A9E9B;"
                                id="btnRegresar">
                            Regresar
                        </button>

                        <button type="submit" class="boton-enviar" id="btnEnviarEncuesta">
                            Enviar encuesta
                        </button>

                    </div>

                </section>

            </form>

            <!-- CONFIRMACIÓN -->
            <section class="tarjeta tarjeta-destacada"
                     id="seccion-gracias"
                     style="display:none; text-align:center; padding:40px 25px;">

                <h2>¡Gracias por participar!</h2>

                <p>
                    Tu participación es importante para promover
                    una convivencia basada en el respeto.
                </p>

                <button type="button" class="boton-enviar"
                        onclick="location.reload()">
                    Responder otra encuesta
                </button>

            </section>

        </main>

        <footer>
            <p>BullyingFree - Proyecto escolar de prevención y convivencia - CBTis 49.</p>
            <p>Juntos podemos construir una escuela libre de bullying.</p>
        </footer>

    </div>
</div>

<script>

const preguntas = [
    "¿Has sentido que algún compañero se burla de ti?",
    "¿Alguna vez te han puesto un apodo que no te guste?",
    "¿Te han dicho insultos por parte de algún compañero?",
    "¿Has sentido rechazo o te has sentido excluido de un grupo intencionalmente?",
    "¿Has visto o sentido que algún compañero te trata de manera diferente?",
    "¿Se han burlado de tu apariencia física?",
    "¿Has hecho o recibido burlas por tu color de piel?",
    "¿Alguna vez se han burlado de tu forma de hablar?",
    "¿Has sentido discriminación por tu forma de vestir?",
    "¿Has hecho o recibido comentarios que te han hecho sentir incómodo?",
    "¿Alguna vez han compartido una foto tuya para burlarse?",
    "¿Has sentido miedo a acercarte a compañeros?",
    "¿Alguna vez te han amenazado o intimidado?",
    "¿Has sido empujado, golpeado o lastimado intencionalmente?",
    "¿Alguna vez te han hecho sentir menos que los demás?",
    "¿Has sentido que te rechazan por tu forma de ser?",
    "¿Has evitado participar en clase por miedo a las burlas?",
    "¿Alguna vez has sentido tristeza por la forma en que te trata algún compañero?",
    "¿Has sentido preocupación al asistir a la escuela por alguna persona?",
    "¿Alguna vez has preferido estar solo para evitar problemas con otros compañeros?",
    "¿Has recibido burlas relacionadas con tu familia?",
    "¿Alguna vez te han discriminado por tu situación económica?",
    "¿Has sentido que te juzgan por tus calificaciones?",
    "¿Alguna vez has visto que un compañero sea víctima de bullying?",
    "¿Has presenciado una situación de bullying y no has sabido cómo ayudar?",
    "¿Consideras que en tu escuela existen situaciones de bullying?"
];

const lista = document.getElementById("lista-preguntas");
const alertaError = document.getElementById("alertaErrorEncuesta");

function escaparTexto(texto) {
    const div = document.createElement("div");
    div.textContent = texto;
    return div.innerHTML;
}

function mostrarErrorEncuesta(mensaje) {
    alertaError.innerHTML = escaparTexto(mensaje);
    alertaError.style.display = "block";
    alertaError.scrollIntoView({ behavior: "smooth", block: "nearest" });
}

function ocultarErrorEncuesta() {
    alertaError.textContent = "";
    alertaError.style.display = "none";
}

preguntas.forEach((pregunta, index) => {

    const numero = index + 1;

    const elemento = document.createElement("div");
    elemento.className = "pregunta-item";

    elemento.innerHTML = `
        <p>${numero}.- ${escaparTexto(pregunta)}</p>

        <div class="opciones-radio">
            <label>
                <input type="radio" name="p${numero}"
                       value="Si" required>
                Sí
            </label>

            <label>
                <input type="radio" name="p${numero}"
                       value="No">
                No
            </label>
        </div>
    `;

    lista.appendChild(elemento);

});

const inputPassword = document.getElementById("contrasena");
const btnTogglePassword = document.getElementById("btnTogglePassword");
const iconoOjo = document.getElementById("iconoOjo");

const svgOjoCerrado = `
    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
    <line x1="1" y1="1" x2="23" y2="23"/>
`;

const svgOjoAbierto = `
    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
    <circle cx="12" cy="12" r="3"/>
`;

btnTogglePassword.addEventListener("click", function () {
    const esPassword = inputPassword.type === "password";
    inputPassword.type = esPassword ? "text" : "password";
    iconoOjo.innerHTML = esPassword ? svgOjoAbierto : svgOjoCerrado;
});

function validarGmailReal(correo) {
    const limpio = correo.trim().toLowerCase();
    const regexGmail = /^[a-z0-9._%+\-]+@gmail\.com$/;

    if (!regexGmail.test(limpio)) {
        return {
            valido: false,
            mensaje: "Escribe un correo válido terminado en @gmail.com"
        };
    }

    const usuario = limpio.split("@")[0];
    if (usuario.length < 6 || usuario.startsWith(".") || usuario.endsWith(".") || usuario.includes("..")) {
        return {
            valido: false,
            mensaje: "El nombre de usuario de Gmail debe tener al menos 6 caracteres y no usar puntos al inicio, al final o seguidos."
        };
    }

    return { valido: true, mensaje: "" };
}

const inputGmail = document.getElementById("correoGmail");
inputGmail.addEventListener("input", function () {
    this.setCustomValidity("");
});

document.getElementById("btnSiguiente").addEventListener("click", function () {

    ocultarErrorEncuesta();

    const campos = [
        inputGmail,
        inputPassword,
        document.getElementById("grado"),
        document.getElementById("edad")
    ];

    for (const campo of campos) {
        campo.setCustomValidity("");
        if (!campo.checkValidity()) {
            campo.reportValidity();
            return;
        }
    }

    const verificacionGmail = validarGmailReal(inputGmail.value);
    if (!verificacionGmail.valido) {
        inputGmail.setCustomValidity(verificacionGmail.mensaje);
        inputGmail.reportValidity();
        return;
    }

    document.getElementById("seccion-datos").style.display = "none";
    document.getElementById("seccion-preguntas").style.display = "block";

    window.scrollTo(0, 0);

});

document.getElementById("btnRegresar").addEventListener("click", function() {

    ocultarErrorEncuesta();
    document.getElementById("seccion-preguntas").style.display = "none";
    document.getElementById("seccion-datos").style.display = "block";

    window.scrollTo(0, 0);

});

document.getElementById("formEncuesta").addEventListener("submit", async function(event) {

    event.preventDefault();
    ocultarErrorEncuesta();

    if (!this.checkValidity()) {
        this.reportValidity();
        return;
    }

    const btnEnviar = document.getElementById("btnEnviarEncuesta");
    btnEnviar.disabled = true;
    btnEnviar.textContent = "Guardando...";

    const datosFormulario = new FormData(this);

    try {
        const respuesta = await fetch(this.action || "encuesta.php", {
            method: "POST",
            body: datosFormulario
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.ok) {
            mostrarErrorEncuesta(resultado.mensaje || "No se pudo guardar la encuesta.");
            btnEnviar.disabled = false;
            btnEnviar.textContent = "Enviar encuesta";
            return;
        }

        document.getElementById("formEncuesta").style.display = "none";
        document.getElementById("seccion-gracias").style.display = "block";

        window.scrollTo(0, 0);
    } catch (error) {
        mostrarErrorEncuesta("No se pudo conectar con encuesta.php. Verifica que tu servidor local esté activo.");
        btnEnviar.disabled = false;
        btnEnviar.textContent = "Enviar encuesta";
    }

});

</script>

</body>
</html>