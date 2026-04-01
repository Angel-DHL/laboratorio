# ADM Calidad Central

## Descripción
ADM Calidad Central es una plataforma de gestión y control de resultados de análisis de muestras. Proporciona una solución integral para el registro y seguimiento de análisis de laboratorio, permitiendo un control eficiente de usuarios y ubicaciones.

## Instalación
Este proyecto está desarrollado en PHP y utiliza SQL Server como base de datos. Puede ser montado tanto en un servidor local como en un servidor web.

### Requisitos
- Servidor web (Apache, Nginx, etc.)
- PHP 7.4 o superior
- SQL Server

### Pasos de Instalación
1. Clona el repositorio en tu servidor local o web.

### Git clone

2. Configura el archivo `config.php` con los detalles de tu base de datos y otras configuraciones necesarias.
3. Importa la base de datos en tu servidor SQL Server utilizando el archivo de script SQL proporcionado.
4. Asegúrate de que el servidor web tenga los permisos adecuados para acceder a los archivos y directorios del proyecto.
5. Inicia el servidor web y accede al proyecto desde tu navegador.

## Uso
ADM Calidad Central permite llevar una bitácora de registros de análisis, gestionando usuarios y ubicaciones. Los usuarios pueden iniciar sesión, registrar nuevos análisis, y consultar el historial de resultados de manera eficiente.

### Funcionalidades Principales
- Registro y gestión de usuarios.
- Registro de análisis de muestras.
- Control de ubicaciones.
- Consultas y reportes de resultados de análisis.

## Estructura del Proyecto
A continuación se describe la estructura principal del proyecto, incluyendo las carpetas y archivos más importantes:

### Carpetas
- `/assets`: Contiene los archivos estáticos como CSS, JavaScript y fuentes.
- `/css`: Hojas de estilo CSS.
- `/js`: Archivos JavaScript.
- `/vendor`: Librerías y dependencias de terceros.
- `/php`: Contiene los archivos PHP que gestionan la lógica del servidor y las interacciones con la base de datos.
- `con-*.php`: Archivos que contienen consultas y filtros específicos para los datos de laboratorio.
- `idx-*.php`: Archivos que manejan formularios e inserciones de datos de muestras y patios.
- `lab-*.php`: Archivos específicos para el manejo de análisis de laboratorio.
- `mt-*.php`: Archivos relacionados con la gestión de materiales y estatus.
- `sec-*.php`: Archivos de seguridad y gestión de usuarios.
- `/secure`: Contiene archivos relacionados con la seguridad y autenticación.
- `index.php`: Página principal de acceso seguro.
- `logout.php`: Archivo para cerrar sesión.
- `securecheck.php`: Archivo para verificar la seguridad de las sesiones.

### Páginas Principales
- `index.php`: Página principal del proyecto.
- `dashboard.php`: Página del tablero de control donde se visualizan los datos de análisis y estadísticas.
- `login.php`: Página de inicio de sesión para los usuarios.

### Librerías y Dependencias
- Bootstrap: Utilizado para el diseño responsivo y los componentes de la interfaz de usuario.
- jQuery: Utilizado para facilitar la manipulación del DOM y las interacciones dinámicas.
- DataTables: Utilizado para la presentación de tablas de datos con funcionalidades de búsqueda y paginación.
- Font Awesome: Utilizado para iconos escalables.

## Contribución
Las mejoras en el proyecto se aplican mediante la colaboración del equipo de laboratorio y calidad. Si deseas contribuir, por favor, contacta al equipo de desarrollo de DEACERO SAPI / ACERÍA CELAYA para más detalles sobre el proceso de contribución.

## Licencia
Este proyecto es propiedad de la empresa DEACERO SAPI / ACERÍA CELAYA. Todos los derechos reservados.

