# Gestión de Empresas y Empleados

Este es un proyecto Laravel que implementa un CRUD completo para gestionar empresas y empleados. Permite crear, leer, actualizar y eliminar empresas y empleados, con una interfaz web moderna usando Bootstrap.

## Características

- **CRUD de Empresas**: Crear, ver, editar y eliminar empresas.
- **CRUD de Empleados**: Crear, ver, editar y eliminar empleados asociados a empresas.
- **Relaciones**: Un empleado pertenece a una empresa (relación uno a muchos).
- **Interfaz Web**: Vistas responsivas con Bootstrap 5.
- **Validación**: Validación de formularios en el backend.
- **Mensajes de Éxito/Error**: Feedback al usuario después de operaciones.

## Requisitos

- PHP 8.1 o superior
- Composer
- Node.js y npm (para assets)
- Base de datos (MySQL, PostgreSQL, SQLite, etc.)

## Instalación

1. **Clona el repositorio:**
   ```bash
   git clone https://github.com/manulopez02022005-coder/Empresas-Empleados-Crud.git
   cd Empresas-Empleados-Crud
   ```

2. **Instala las dependencias de PHP:**
   ```bash
   composer install
   ```

3. **Instala las dependencias de JavaScript:**
   ```bash
   npm install
   ```

4. **Configura el archivo de entorno:**
   Copia el archivo de ejemplo y configura tu base de datos:
   ```bash
   cp .env.example .env
   ```
   Edita `.env` y configura las variables de base de datos (DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).

5. **Genera la clave de aplicación:**
   ```bash
   php artisan key:generate
   ```

6. **Ejecuta las migraciones y seeders:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   Esto creará las tablas y poblará la base de datos con datos de ejemplo.

7. **Compila los assets (opcional):**
   ```bash
   npm run build
   ```

8. **Inicia el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   Accede a `http://localhost:8000` en tu navegador.

## Uso

- **Empresas**: Navega a `/empresas` para gestionar empresas.
- **Empleados**: Navega a `/empleados` para gestionar empleados.
- La aplicación incluye navegación entre secciones.

## Estructura del Proyecto

- **Modelos**: `Empresa` y `Empleado` con relaciones Eloquent.
- **Controladores**: `EmpresaController` y `EmpleadoController` con métodos CRUD.
- **Vistas**: Blade templates en `resources/views/empresas/` y `resources/views/empleados/`.
- **Rutas**: Definidas en `routes/web.php` usando resource routes.
- **Migraciones**: Crean las tablas `empresas` y `empleados`.
- **Seeders**: Poblan la base de datos con datos de ejemplo.

## Tecnologías Utilizadas

- **Laravel 11**: Framework PHP.
- **Bootstrap 5**: Framework CSS para la interfaz.
- **MySQL/PostgreSQL/SQLite**: Base de datos.
- **Eloquent ORM**: Para interacciones con la base de datos.

## Contribución

Si deseas contribuir:
1. Fork el repositorio.
2. Crea una rama para tu feature (`git checkout -b feature/nueva-funcionalidad`).
3. Commit tus cambios (`git commit -am 'Agrega nueva funcionalidad'`).
4. Push a la rama (`git push origin feature/nueva-funcionalidad`).
5. Crea un Pull Request.

## Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

---

# Company and Employee Management System

This is a Laravel project that implements a complete CRUD for managing companies and employees. It allows creating, reading, updating, and deleting companies and employees, with a modern web interface using Bootstrap.

## Features

- **Company CRUD**: Create, view, edit, and delete companies.
- **Employee CRUD**: Create, view, edit, and delete employees associated with companies.
- **Relationships**: An employee belongs to a company (one-to-many relationship).
- **Web Interface**: Responsive views with Bootstrap 5.
- **Validation**: Backend form validation.
- **Success/Error Messages**: User feedback after operations.

## Requirements

- PHP 8.1 or higher
- Composer
- Node.js and npm (for assets)
- Database (MySQL, PostgreSQL, SQLite, etc.)

## Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/manulopez02022005-coder/Empresas-Empleados-Crud.git
   cd Empresas-Empleados-Crud
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies:**
   ```bash
   npm install
   ```

4. **Configure the environment file:**
   Copy the example file and configure your database:
   ```bash
   cp .env.example .env
   ```
   Edit `.env` and set the database variables (DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).

5. **Generate the application key:**
   ```bash
   php artisan key:generate
   ```

6. **Run migrations and seeders:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   This will create the tables and populate the database with sample data.

7. **Compile assets (optional):**
   ```bash
   npm run build
   ```

8. **Start the development server:**
   ```bash
   php artisan serve
   ```
   Access `http://localhost:8000` in your browser.

## Usage

- **Companies**: Navigate to `/empresas` to manage companies.
- **Employees**: Navigate to `/empleados` to manage employees.
- The application includes navigation between sections.

## Project Structure

- **Models**: `Empresa` and `Empleado` with Eloquent relationships.
- **Controllers**: `EmpresaController` and `EmpleadoController` with CRUD methods.
- **Views**: Blade templates in `resources/views/empresas/` and `resources/views/empleados/`.
- **Routes**: Defined in `routes/web.php` using resource routes.
- **Migrations**: Create the `empresas` and `empleados` tables.
- **Seeders**: Populate the database with sample data.

## Technologies Used

- **Laravel 11**: PHP Framework.
- **Bootstrap 5**: CSS Framework for the interface.
- **MySQL/PostgreSQL/SQLite**: Database.
- **Eloquent ORM**: For database interactions.

## Contributing

If you want to contribute:
1. Fork the repository.
2. Create a branch for your feature (`git checkout -b feature/new-feature`).
3. Commit your changes (`git commit -am 'Add new feature'`).
4. Push to the branch (`git push origin feature/new-feature`).
5. Create a Pull Request.

## License

This project is under the MIT License. See the `LICENSE` file for more details.

Este proyecto está bajo la Licencia MIT. Ver el archivo LICENSE para más detalles.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
