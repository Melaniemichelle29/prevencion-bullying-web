📘 Documentación Técnica: Plataforma de Prevención del Bullying "ROMPER EL SILENCIO"
Materia: Implementación de Aplicaciones Web  
Semana 14: Documentación Técnica, Estructura y Proceso de Despliegue
---
📌 1. Información General del Proyecto
Nombre del Proyecto: Plataforma de Prevención del Bullying "ROMPER EL SILENCIO"
Institución: Centro de Bachillerato Tecnológico Industrial y de Servicios No. 49 (CBTis 49)
Equipo de Desarrollo / Autores:
Víctor Manuel Flores López — Rol: Líder de Proyecto / Backend
Anayram Castellanos Rojas — Rol: Frontend / UI Designer
Melanie Michelle Becerra Blanco — Rol: Base de Datos / QA Tester
Grupo y Turno: 5º Semestre - Grupo F
Profesora: Dunia Luna Martínez
Enlace al Repositorio en GitHub: [https://github.com/Melaniemichelle29/prevencion-bullying-web]
Enlace al Sitio Web Publicado: (https://github.com/Melaniemichelle29/prevencion-bullying-web)
---
🎯 2. Descripción General y Propósito del Sitio
2.1 ¿Qué es este sitio web?
Plataforma web informativa e interactiva diseñada para crear conciencia en la comunidad estudiantil sobre la prevención del acoso escolar (bullying). El sitio ofrece información sobre qué es el acoso, sus consecuencias y líneas de ayuda gratuita, además de contar con un módulo de mensajes de convivencia y una encuesta diagnóstica de 31 reactivos con validación de datos, sesiones y almacenamiento en base de datos mediante PHP y MySQL.
2.2 Problema que resuelve
Falta de canales seguros de expresión: Permite a los estudiantes enviar mensajes de apoyo, reflexiones o propuestas de convivencia de forma identificada o anónima (`contacto.php`).
Desconocimiento y diagnóstico escolar: Informa sobre el impacto del bullying presencial y digital, y recopila datos mediante una encuesta estructurada de 31 preguntas (`encuesta.php`) para medir la percepción y frecuencia del problema en la escuela.
2.3 Público Objetivo
Estudiantes de 12 a 18 años: Para informarse, consultar líneas de apoyo, dejar mensajes positivos y responder la encuesta.
Docentes, tutores y orientadores educativos: Para analizar las respuestas recopiladas y fomentar una cultura de paz.
---
💻 3. Requisitos del Sistema y Stack Tecnológico
Capa / Herramienta	Tecnología / Programa	Versión Recomendada	Función en el Proyecto
Frontend	HTML5, CSS3	HTML5 / CSS3	Estructura semántica (`index.php`, formularios) y diseño responsivo (`estilo.css`).
Backend	PHP	PHP 8.x	Procesamiento de formularios POST, sesiones (`session_start`), validaciones y sanitización.
Base de Datos	MySQL / MariaDB	MySQL 8.0 / MariaDB 10.x	Almacenamiento persistente de la encuesta y mensajes de convivencia.
Servidor Local	XAMPP (Apache + MySQL)	XAMPP 8.2+	Entorno de pruebas y desarrollo en computadora local (`localhost`).
Hosting Remoto	InfinityFree	Plan Gratuito	Servidor de producción público para alojamiento web, PHP y MySQL.
Gestión BD Remota	phpMyAdmin	5.x	Administrador de tablas, ejecución de scripts SQL y consulta de registros.
Transferencia FTP	FileZilla Client / File Manager	Última estable	Subida de archivos del proyecto hacia la carpeta `htdocs` del servidor.
Control de Versiones	Git y GitHub	Git 2.40+	Control de cambios y respaldo del código fuente en repositorio remoto.
Editor de Código	Visual Studio Code	Última estable	Desarrollo y depuración de archivos `.php`, `.css` y `.sql`.
---
📂 4. Estructura de Directorios del Proyecto
```text
unidos_contra_el_acoso/
├── estilo.css              # Hoja de estilos visuales y diseño adaptable
├── index.php               # Página principal: información, líneas de ayuda y acceso a encuesta
├── contacto.php            # Formulario y procesador POST de mensajes de convivencia
├── encuesta.php            # Cuestionario interactivo de 31 preguntas sobre bullying
├── gracias.php             # Validador backend y guardado en MySQL de las 31 respuestas
├── db.php                  # Conexión PDO segura a MySQL (resguardada en .gitignore)
├── schema.sql              # Script SQL para crear las tablas en phpMyAdmin
├── imagen1.jpeg            # Imagen de encabezado
├── imagen2.jpg             # Imagen de bullying
├── imagen3.jpg             # Imagen de cierre informativo
├── imagen.jpeg             # Imagen de sección final
├── .gitignore              # Exclusión de archivos sensibles (db.php) en Git
└── README.md               # Documentación técnica oficial del proyecto
```
Descripción de Archivos Clave
`index.php`: Inicia la sesión PHP, presenta la información preventiva sobre el bullying y sus consecuencias tanto para las víctimas como para los agresores, incluye teléfonos de ayuda (Línea de Salud Mental y DIF), contiene el enlace para mensajes de convivencia y el formulario inicial que captura el nombre (`fname`) hacia la encuesta.
`contacto.php`: Gestiona el envío y validación en una misma vista de mensajes de convivencia (nombre opcional o anónimo, grado/grupo opcional para resguardar datos personales y un mensaje obligatorio de 5 a 500 caracteres enfocado en motivar a las personas y fomentar una convivencia basada en el respeto).
`encuesta.php`: Valida el nombre recibido desde `index.php`, lo guarda en `$_SESSION['nombre']` y despliega las 31 preguntas de opción múltiple (`radio`) con atributos `required`.
`gracias.php`: Recibe las 31 respuestas por `POST`, las valida mediante listas blancas (`in_array`) para evitar alteraciones, las inserta en la tabla `encuestas` mediante consultas preparadas PDO y muestra la confirmación personalizada al usuario.
`db.php`: Archivo de configuración y conexión segura a la base de datos remota MySQL en InfinityFree mediante PDO (`utf8mb4`), con manejo de excepciones (`PDOException`) y registro silencioso de errores (`error_log`).
---
🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)
Clonar Repositorio:
```bash
   cd C:/xampp/htdocs/
   git clone https://github.com/Melaniemichelle29/prevencion-bullying-web.git
   ```
Iniciar Servidores en XAMPP Control Panel: Iniciar los módulos Apache y MySQL.
Importar Base de Datos:
Entrar a `http://localhost/phpmyadmin`.
Crear la base de datos local (`cbtis_web`) e importar el archivo `schema.sql`.
Verificar `db.php` Local:
```php
   <?php
   $host     = 'localhost';
   $dbname   = 'cbtis_web';
   $user     = 'root';
   $password = '';
   ?>
   ```
Prueba en Navegador: Abrir `http://localhost/unidos_contra_el_acoso/index.php`.
---
🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)
Crear Base de Datos Remota: En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar el script SQL para crear las tablas `mensajes` y `encuestas` dentro de `if0_43417739_prevencion_bullying`.
Actualizar `db.php` para Producción:
```php
   <?php
   $host     = "sql208.infinityfree.com";
   $dbname   = "if0_43417739_prevencion_bullying";
   $user     = "if0_43417739";
   $password = "********"; // Credencial privada configurada directamente en el servidor
   ?>
   ```
Subir por FTP en FileZilla (o File Manager):
Conectar con el servidor FTP (`ftpupload.net`), Usuario (`if0_43417739`), Puerto `21`.
Transferir todos los archivos locales dentro de la carpeta pública `htdocs`.
Confirmar que el archivo inicial `index.php` cargue correctamente en `https://becerra-melanie.infinityfreeapp.com`.
---
🛡️ 7. Arquitectura de Datos y Seguridad Web
7.1 Esquema de la Tabla `mensajes`
Campo	Tipo	Llave / Restricción	Descripción
`id`	`INT`	`PRIMARY KEY` (Auto Increment)	Identificador único del mensaje
`mensaje`	`VARCHAR(500)`	`NOT NULL`	Texto ingresado por el usuario
`fecha`	`TIMESTAMP`	`DEFAULT CURRENT_TIMESTAMP`	Fecha y hora de registro automático
7.2 Esquema de la Tabla `encuestas`
Campo	Tipo	Llave / Restricción	Descripción
`id`	`INT`	`PRIMARY KEY` (Auto Increment)	Identificador único de la encuesta
`nombre`	`VARCHAR(100)`	`NOT NULL`	Nombre del participante (o Anónimo)
`p1` – `p31`	`VARCHAR(50)`	`NOT NULL`	Respuestas validadas a las 31 preguntas
`fecha_registro`	`TIMESTAMP`	`DEFAULT CURRENT_TIMESTAMP`	Fecha y hora de envío automático
7.3 Medidas de Seguridad
Consultas Preparadas PDO: Evitan la manipulación directa de sentencias SQL e inyección SQL en PHP (`prepare()` y `execute()`).
Sanitización XSS: Aplicación de `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` en salidas de texto.
Validación Doble Capa: Restricciones HTML5 en el cliente más validación estricta con listas blancas (`in_array`) en el servidor PHP.
---
📊 8. Control de Calidad: Pruebas y Rendimiento
Criterio Evaluado	Resultado Obtenido
Pruebas Funcionales	Verificación exitosa de envíos correctos hacia MySQL (`mensajes` y `encuestas`) y bloqueo de campos vacíos o alterados.
Auditoría Lighthouse	Puntuación de rendimiento $\ge 85$, tiempo de carga $< 3$ segundos e imágenes optimizadas.
---
🔄 9. Flujo de Trabajo con Git y GitHub
```bash
git status
git add README.md .gitignore
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```
---
📝 10. Conclusiones
La documentación técnica estructurada respalda la trazabilidad, seguridad y despliegue funcional del proyecto web "ROMPER EL SILENCIO" en un entorno de producción real, integrando validación en doble capa y persistencia segura en MySQL mediante PDO.
