# 📘 Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  

---

## 📌 1. Información General del Proyecto

- **Nombre del Proyecto:** Plataforma de Prevención del Bullying "ROMPER EL SILENCIO"
- **Institución:** Centro del Bachillerato Tecnológico Industrial y de Servicios No. 49
- **Equipo de Desarrollo / Autores:**
  - Alumno 1: Victor Manuel Flores Lopez - Rol: Líder de Proyecto / Backend
  - Alumno 2: Anayram Castellanos Rojas - Rol: Frontend / UI Designer
  - Alumno 3: Melanie Michelle Becerra Blanco - Rol: Base de Datos / QA Tester
- **Grupo y Turno:** 5º Semestre - Grupo F
- **Profesor(a):** Dunia Luna Martinez
- **Enlace al Repositorio en GitHub:** [https://github.com/Melaniemichelle29/prevencion-bullying-web](https://github.com/Melaniemichelle29/prevencion-bullying-web)
- **Enlace al Sitio Web Publicado:** [https://becerra-melanie.infinityfreeapp.com/index.php](https://becerra-melanie.infinityfreeapp.com/index.php)

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
Plataforma web informativa e interactiva diseñada para crear conciencia en la comunidad estudiantil sobre la prevención del acoso escolar (bullying). El sitio ofrece información sobre qué es el acoso, sus consecuencias y líneas de ayuda gratuita, además de contar con un módulo de mensajes de convivencia y una encuesta diagnóstica de 31 reactivos con validación de datos, sesiones y almacenamiento en base de datos mediante PHP y MySQL.

### 2.2 Problema que resuelve
- **Falta de canales seguros de expresión:** Permite a los estudiantes enviar mensajes de apoyo, reflexiones o propuestas de convivencia de forma identificada o anónima (`contacto.php`).
- **Desconocimiento y diagnóstico escolar:** Informa sobre el impacto del bullying presencial y digital, y recopila datos mediante una encuesta estructurada de 31 preguntas (`encuesta.php`) para medir la percepción y frecuencia del problema en la escuela.

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:** Para informarse, consultar líneas de apoyo, dejar mensajes positivos y responder la encuesta. 
2. **Docentes, tutores y orientadores educativos:** Para analizar las respuestas recopiladas y fomentar una cultura de paz.  

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

| Capa / Herramienta | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3 | HTML5 / CSS3 | Para la estructura semántica (`index.php`, formularios) y el diseño responsivo (`estilo.css`). |
| **Backend** | PHP | PHP 8.x | Para el procesamiento de formularios POST, manejo de sesiones (`session_start`), validaciones y sanitización. |
| **Base de Datos** | MySQL / MariaDB | MySQL 8.0 / MariaDB 10.x | Para el almacenamiento persistente de la encuesta y los mensajes de convivencia. |
| **Servidor Local** | XAMPP (Apache + MySQL) | XAMPP 8.2+ | Como entorno de pruebas y desarrollo en computadora local (`localhost`). |
| **Hosting Remoto** | InfinityFree | Plan Gratuito | Como servidor de producción público para alojamiento web, PHP y MySQL. |
| **Gestión BD Remota** | phpMyAdmin | 5.x | Para administrar tablas, ejecutar scripts SQL y consultar registros. |
| **Transferencia FTP** | FileZilla Client / File Manager | Última estable | Para subir los archivos del proyecto hacia la carpeta `htdocs` del servidor. |
| **Control de Versiones** | Git y GitHub | Git 2.40+ | Para el control de cambios y respaldo del código fuente en repositorio remoto. |
| **Editor de Código** | Visual Studio Code | Última estable | Para el desarrollo y depuración de archivos `.php`, `.css` y `.sql`. |

---

## 📂 4. Estructura de Directorios del Proyecto

```text
prevencion-bullying-web/
├── estilo.css              # Hoja de estilos visuales y diseño adaptable
├── index.php               # Página principal: información, líneas de ayuda y acceso a encuesta
├── contacto.php            # Formulario y procesador POST de mensajes de convivencia
├── encuesta.php            # Cuestionario interactivo de 31 preguntas sobre bullying
├── gracias.php             # Validador backend y guardado en MySQL de las 31 respuestas
├── db.php                  # Conexión PDO segura a MySQL (resguardada en .gitignore)
├── prevencion_bullying.sql # Script SQL para crear las tablas en phpMyAdmin
├── imagen1.jpeg            # Imagen de encabezado
├── imagen2.jpg             # Imagen de bullying
├── imagen3.jpg             # Imagen de cierre informativo
├── imagen.jpeg             # Imagen de sección final
├── .gitignore              # Exclusión de archivos sensibles (db.php) en Git
└── README.md               # Documentación técnica oficial del proyecto
```

## Descripción de Archivos Clave:
- **`index.php`**: Inicia la sesión PHP, presenta la información preventiva sobre el bullying y sus consecuencias tanto para las víctimas como para los agresores, incluye teléfonos de ayuda (Línea de Salud Mental y DIF), contiene el enlace para mensajes de convivencia y el formulario inicial que captura el nombre (`fname`) hacia la encuesta.
- **`db.php`**: Archivo de configuración y conexión segura a la base de datos remota MySQL en InfinityFree mediante PDO (`utf8mb4`), con manejo de excepciones (`PDOException`) y registro silencioso de errores. 
- **`contacto.php`**:Gestiona el envío y validación en una misma vista de mensajes de convivencia (nombre opcional o anónimo, grado/grupo opcional para resguardar datos personales y un mensaje obligatorio de 5 a 500 caracteres enfocado en motivar a las personas y fomentar una convivencia basada en el respeto).
- **`prevencion_bullying.sql`**: Script SQL generado para MySQL / MariaDB (`utf8mb4`) que contiene la estructura completa de la base de datos (`prevencion_bullying`) y las sentencias `CREATE TABLE` de las tablas `mensajes` y `encuestas` (con sus 31 reactivos y marcas de tiempo automáticas) para su importación en phpMyAdmin tanto en entorno local (XAMPP) como en producción (InfinityFree).

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone https://github.com/Melaniemichelle29/prevencion-bullying-web
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `prevencion_bullying.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'prevencion_bullying';
   $user = 'root';
   $password = 'CLAVE_ASIGNADA';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/prevencion-bullying-web/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sqlXXX.infinityfree.com";
   $dbname   = "if0_43417739_XXXX";
   $user     = "if0_43417739";
   $password = "CLAVE_ASIGNADA_EN_INFINITYFREE";
   ```
3. **Subir Archivos desde InfinityFree (File manager):**
   * Entrar al panel de control de InfinityFree y abrir el 'File Manager' (Administrador de archivos).
   * Entrar a la carpeta pública**`htdocs`** y subir los archivos del proyecto directamente en la raíz.
   * Confirmar que el archivo inicial sea `index.php` y abrir https://becerra-melanie.infinityfreeapp.com/index.php para verificar que cargue bien. 

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de Tablas en MySQL

**Tabla `mensajes` (Formulario de Convivencia)**
| Campo | Tipo | Llave | Descripción |
| :--- | :--- | :--- | :--- |
| id      | INT          | Primary Key | Autoincremental                  |
| mensaje | VARCHAR(500) | NOT NULL    | Texto ingresado por el usuario   |
| fecha   | TIMESTAMP    | DEFAULT     | Timestamp de registro automático |

**Tabla `encuestas` (Cuestionario de 31 reactivos)**
| Campo    | Tipo        | Llave       | Descripción                      |
| :--- | :--- | :--- | :--- |
| id       | INT         | Primary Key | Autoincremental                  |
| nombre   | VARCHAR(50) | NOT NULL    | Nombre del participante validado |
| p1 – p31 | VARCHAR(50) | NOT NULL    | Respuestas de las 31 preguntas   |

### 7.2 Medidas de Seguridad
1. **Consultas Preparadas PDO:** Evitan la manipulación directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto.
3. **Validación Doble Capa:** HTML5 en cliente + PHP en servidor (listas blancas y expresiones regulares).

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales:** Verificación exitosa de envíos correctos hacia MySQL (`mensajes` y `encuestas`) y bloqueo de campos vacíos o alterados.
* **Auditoría Lighthouse:** Puntuación de rendimiento $\ge 85$, tiempo de carga $< 3$ segundos e imágenes optimizadas.

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones
El desarrollo de "ROMPER EL SILENCIO" nos permitió aplicar los conocimientos adquiridos durante la materia mediante la creación de una plataforma web enfocada en informar y prevenir el bullying. Además, fortalecimos nuestras habilidades en programación, bases de datos y seguridad web, creando una herramienta que busca fomentar el respeto y una mejor convivencia escolar.
