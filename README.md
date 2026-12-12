# Prevencion bullying
## 📘 Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `Prevencion bullying`
* **Institución:** `Centro de Barchillerato Tecnologico industrial y de servicios No.49`
* **Equipo de Desarrollo / Autores:**
  * `[Alumno 1 - Rol: Alan Alvizo Rivera: Lider  del Proyecto,ciber seguridad/ Backend`
  * `[Alumno 2 - Rol: Sarahi Gonzalez Vejar: Desarrollo de interfaz  del sitio web /codigo HTML`
  * `[Alumno 3 - Rol: Wendy Sofia Cruz Ordoñez / Elaboracion  del README`
* **Grupo y Turno:** `5.E Semestre - Grupo E`
* **Profesor(a):** `Dunia Luna Martinez`
* **Enlace al Repositorio en GitHub:** `https://github.com/AlanAlvizoRivera-alumno29/prevencion-bullying-web-`
* **Enlace al Sitio Web Publicado:** `http://alvizo-alan-software.infinityfreeapp.com`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`BullyingFree es una página web creada para  informar a  las personas y poder concientizar el bullying o acoso escolar lo que nuestra pagina ofrece es información para que las personas puedan puedan conocer esta problemática, identificar  que tipo de acoso estan enfrentandoy comprender sus consecuencias,  y nuestra pagina cuenta con herramientas para responder una encuesta, enviar mensajes y registrar reportes relacionados con situaciones,

El propósito de la pagina es ofrecer un espacio seguro que puedan exponer lo que estan pasando y brindar un tipo de ayuda, o que se puedan desahogar.`

### 2.2 Problema que resuelve
* `Brinda información para reconocer y comprender el bullying.`
* `Da visibilidad a las situaciones de acoso escolar y sus consecuencias.`
* `Permite responder una encuesta relacionada con el tema.`
* `Ofrece un medio para enviar mensajes y registrar reportes.`


### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:** Para consultar información, conocer los tipos de bullying y utilizar la encuesta.
2. **Comunidad escolar:** Para informarse y crear conciencia sobre la prevención del acoso escolar.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

| Capa / Herramienta | Tecnología / Programa | Versión recomendada | Función en el proyecto |
|---|---|---|---|
| **Frontend** | HTML y CSS | Actual | Estructura y diseño de las páginas del sitio. |
| **Interactividad** | JavaScript | Actual | Funciones e interacciones integradas en los archivos del sitio. |
| **Backend** | PHP | Compatible con el servidor | Procesamiento de formularios y comunicación con la base de datos. |
| **Base de datos** | MySQL | Compatible con el servidor | Almacenamiento de la información enviada desde el sitio. |
| **Servidor local** | XAMPP | Actual | Ejecución y pruebas del proyecto en localhost. |
| **Hosting remoto** | Por definir | — | Publicación del proyecto en Internet. |
| **Gestión de base de datos** | phpMyAdmin | Según instalación | Administración de la base de datos. |
| **Transferencia FTP** | Por definir | — | Transferencia de archivos al servidor, si se utiliza. |
| **Control de versiones** | Git y GitHub | Actual | Control de cambios y respaldo del código. |
| **Editor de código** | Visual Studio Code | Actual | Desarrollo y edición de los archivos del proyecto. |

## 📂 4. Estructura de Directorios del Proyecto

```text
prevencion_bullying/BulligFree
│
├── .git/
├── bullying.jpeg
├── contacto.php
├── db.php
├── encuesta.php
├── estilos.css
├── imagen1.webp
├── imagen2.webp
├── imagen3.webp
├── imagen4.webp
├── imagen5.webp
├── imagen6.webp
├── imagen7.webp
├── imagen8.webp
├── imagen9.webp
├── imagen10.webp
├── index.php
├── informacion.html
├── testimoniobullying.html
└── tiposbullying.html
```

### Descripción de archivos clave

- **`index.php`:** Página principal del sitio web.
- **`estilos.css`:** Hoja de estilos utilizada para el diseño de las páginas.
- **`encuesta.php`:** Archivo relacionado con la encuesta sobre bullying.
- **`contacto.php`:** Archivo relacionado con el envío de mensajes o información de contacto.
- **`db.php`:** Archivo destinado a la conexión con la base de datos.
- **`informacion.html`:** Página con información relacionada con el bullying.
- **`tiposbullying.html`:** Página que presenta los tipos de bullying.
- **`testimoniobullying.html`:** Página relacionada con testimonios sobre el bullying.
- **Archivos de imagen:** Recursos gráficos utilizados en las páginas del sitio.
- **`.git/`:** Carpeta de control de versiones de Git.
---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone [http://alvizo-alan-software.infinityfreeapp.com]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `schema.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'cbtis_web';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/tu_proyecto/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción 

El proyecto tiene una versión publicada mediante InfinityFree:

**Sitio web:**  
( codigo de sitio web: http://alvizo-alan-software.infinityfreeapp.com)
### Proceso general de despliegue

1. Crear la base de datos remota correspondiente al proyecto.
2. Abrir phpMyAdmin desde el panel del hosting.
3. Crear o importar las tablas necesarias.
4. Configurar la conexión de PHP con la base de datos remota.
5. Transferir los archivos del proyecto al alojamiento web.
6. Colocar los archivos públicos del proyecto en la carpeta correspondiente del hosting.
7. Comprobar que el archivo principal se pueda abrir correctamente desde el dominio publicado.
8. Realizar pruebas de los formularios y de la conexión con la base de datos.
---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `mensajes`

| Campo | Tipo | Restricción / valor | Descripción |
|---|---|---|---|
| `id` | INT(11) | NOT NULL | Identificador del registro. |
| `p1` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 1 de la encuesta. |
| `p2` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 2 de la encuesta. |
| `p3` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 3 de la encuesta. |
| `p4` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 4 de la encuesta. |
| `p5` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 5 de la encuesta. |
| `p6` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 6 de la encuesta. |
| `p7` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 7 de la encuesta. |
| `p8` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 8 de la encuesta. |
| `p9` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 9 de la encuesta. |
| `p10` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 10 de la encuesta. |
| `p11` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 11 de la encuesta. |
| `p12` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 12 de la encuesta. |
| `p13` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 13 de la encuesta. |
| `p14` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 14 de la encuesta. |
| `p15` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 15 de la encuesta. |
| `p16` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 16 de la encuesta. |
| `p17` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 17 de la encuesta. |
| `p18` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 18 de la encuesta. |
| `p19` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 19 de la encuesta. |
| `p20` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 20 de la encuesta. |
| `p21` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 21 de la encuesta. |
| `p22` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 22 de la encuesta. |
| `p23` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 23 de la encuesta. |
| `p24` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 24 de la encuesta. |
| `p25` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 25 de la encuesta. |
| `p26` | VARCHAR(10) | DEFAULT NULL | Respuesta de la pregunta 26 de la encuesta. |
| `fecha` | TIMESTAMP | CURRENT_TIMESTAMP | Fecha y hora en que se registra la información. |


### Tabla `mensajes`

| Campo | Tipo | Llave / restricción | Descripción |
|---|---|---|---|
| `id` | INT | Primary Key | Identificador del mensaje. |
| `mensaje` | VARCHAR(500) | NOT NULL | Texto ingresado por el usuario. |
| `fecha` | TIMESTAMP | DEFAULT | Fecha y hora del registro. |

### Tabla `reportes`

| Campo | Tipo | Restricción / valor | Descripción |
|---|---|---|---|
| `id` | INT(11) | NOT NULL | Identificador del reporte. |
| `nombre` | VARCHAR(150) | NOT NULL | Nombre registrado en el reporte. |
| `edad` | INT(11) | NOT NULL | Edad de la persona. |
| `grupo` | VARCHAR(50) | NOT NULL | Grupo escolar. |
| `problema` | TEXT | NOT NULL | Descripción de la situación reportada. |
| `fecha` | TIMESTAMP | CURRENT_TIMESTAMP | Fecha y hora del registro. |

### 7.2 Medidas de Seguridad
Entre las medidas de seguridad contempladas para el proyecto se encuentran:

- **Consulta de PDO:** Permite ejecutar las intrucciones de las bases de datos  de manera segura en SQL.
- **Validación en cliente y servidor:** Revisión de los datos desde el navegador y desde PHP.
- **Sanitizacion:** Uso de funciones como `htmlspecialchars()` cuando corresponda para evitar que el texto ingresado se interprete como código HTML.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

Se deben comprobar los principales componentes del sitio:

| Prueba | Resultado esperado |
|---|---|
| Carga de la página principal | El sitio se muestra correctamente. |
| Navegación entre páginas | Los apartados del sitio abren correctamente. |
| Encuesta | El usuario puede responder y enviar la encuesta. |
| Envío de mensajes | La información se recibe y registra correctamente. |
| Envío de reportes | Los datos del reporte se registran correctamente. |
| Campos obligatorios | Se validan los datos requeridos antes de enviar. |
| Base de datos | La información enviada se almacena en las tablas correspondientes. |
| Visualización en distintos dispositivos | El contenido se puede consultar desde diferentes tamaños de pantalla. |

### Rendimiento

- Tiempo de carga de las páginas.
- Optimización de imágenes.
- Funcionamiento de los formularios.
- Navegación y respuesta de los elementos del sitio.


## 🔄 9. Flujo de Trabajo con Git y GitHub

(CODIGO DE GIT: https://github.com/AlanAlvizoRivera-alumno29/prevencion-bullying-web-)

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

Nuestro proyecto, prevención, bullying en nuestra web llamada  **BullyingFree**  fue creada para crear conciencia hacia las personas sobre el bullying, y pueden llegar a tener los recursos necesarios para saber qué tipo de bullying están enfrentando, que llegue a hacer un lugar seguro en el cual puedan desahogarse.

En todo momento nos pusimos a pensar en el lugar de los usuarios, por lo cual utilizamos y creamos un desarrollo de nuestra página , con herramientas como GitHub y InfinityFree para almacenar y publicar nuestro proyecto también trabajamos con una base de datos para organizar la información y permitir el funcionamiento de las diferentes secciones de la página. 

GitHub nos permitió guardar nuestro código realizar modificaciones y llevar un registro de los cambios que fuimos haciendo durante el desarrollo del proyecto

InfinityFree también fue de gran ayuda en la página web ya que pudimos transferirnos de manera gratuita y hacer que otras personas puedan acceder a ella mediante internet.

## 🔗 Enlaces

- **Repositorio GitHub:** `https://github.com/AlanAlvizoRivera-alumno29/prevencion-bullying-web-`
- **Sitio web publicado:** `http://alvizo-alan-software.infinityfreeapp.com`
- **Sitio local:** `http://localhost/prevencion_bullying/`


