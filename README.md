📝 Symfony Blog - Proyecto FCT

Este es un proyecto de blog robusto desarrollado como parte de mi formación académica, enfocado en la gestión dinámica de contenidos, seguridad de usuarios y relaciones complejas entre entidades.

✨ Funcionalidades

🔐 Seguridad: Sistema de autenticación completo con roles (ADMIN/USER).

👑 Panel Administrativo: CRUD completo de artículos y categorías solo para administradores.

💬 Interacción: Sistema de comentarios bidireccional vinculado a usuarios y artículos.

🗂️ Organización: Filtrado dinámico por categorías y buscador integrado.

📄 Paginación: Navegación fluida entre listados de artículos.

🛠️ Tecnologías utilizadas

Herramienta

Versión / Uso

Symfony

5.4 (LTS)

PHP

8.1 o superior

Doctrine

ORM para gestión de MySQL

Twig

Motor de plantillas profesional

MakerBundle

Scaffolding y generación de código

⚙️ Instalación Local

Sigue estos pasos para levantar el proyecto en tu entorno de desarrollo:

Clona el repositorio

git clone [https://github.com/manue2011/symfony-blog-app.git](https://github.com/manue2011/symfony-blog-app.git)
cd symfony-blog-app


Instala las dependencias

composer install


Configura el entorno
Crea un archivo .env.local y define tu conexión a la base de datos:

DATABASE_URL="mysql://usuario:contraseña@127.0.0.1:3306/mi_blog?serverVersion=8.0"


Ejecuta las migraciones

php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate


Inicia el servidor

symfony server:start


👤 Autor

Desarrollado por Manuel Zárate Marroquín.

Preparado para el entorno de prácticas (FCT).