#  Visitas Mapa – Laravel + Vue.js

Proyecto desarrollado con **Laravel (Backend)** y **Vue.js 3 (Frontend)** con visualización geográfica usando **Leaflet**. Permite registrar visitas con ubicación exacta haciendo clic en el mapa.


##  Funcionalidades principales

 Registrar una nueva visita con:
- Nombre del visitante  
- Correo electrónico  
- Ubicación geográfica (latitud y longitud) seleccionada directamente en el mapa  

 Visualizar todas las visitas registradas:
- En una lista ordenada  
- Marcadores interactivos en el mapa  

 Tecnologías modernas:
- Laravel 10 (API RESTful)
- Vue.js 3 + Composition API
- Leaflet.js (mapa interactivo)
- Vite (bundler rápido)



##  Requisitos del sistema

Asegúrate de tener instalado:

- **PHP >= 8.1**
- **Composer** (gestor de dependencias de PHP)
- **Node.js >= 16** (con npm)
- **MySQL** o MariaDB
- **Git**


##  Instalación paso a paso

Sigue estos pasos para levantar el proyecto localmente.

levanta el servidor desde consola: php artisan serve

# 1. Clonar repositorio
```bash
git clone https://github.com/jeshua8es/visitas-mapa.git
cd visitas-mapa

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar ambiente
cp .env.example .env
php artisan key:generate

# 4. Configurar base de datos en .env
DB_DATABASE=visits_db
DB_USERNAME=root
DB_PASSWORD=

# 5. Migrar y ejecutar
php artisan migrate
php artisan jwt:secret
php artisan serve

Accede a la aplicación desde:
http://localhost:8000/mapa-visitas 

/////////////////////////////////////////

-  **API RESTful** completa con Laravel
-  **Autenticación JWT** segura
-  **Frontend moderno** con Vue.js 3
-  **Mapas interactivos** con Leaflet
-  **Comandos Artisan** interactivos
-  **Diseño responsive**

##  Documentación de Endpoints

A continuación, se describen los endpoints disponibles en la API RESTful:

### Autenticación

- **POST /api/login**
  - **Descripción**: Inicia sesión y genera un token JWT.
  - **Parámetros**:
    ```json
    {
      "email": "usuario@ejemplo.com",
      "password": "contraseña"
    }
    ```
  - **Respuesta**:
    ```json
    {
      "access_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
      "token_type": "bearer",
      "expires_in": 3600
    }
    ```

- **POST /api/register**
  - **Descripción**: Registra un nuevo usuario.
  - **Parámetros**:
    ```json
    {
      "name": "Usuario",
      "email": "usuario@ejemplo.com",
      "password": "contraseña",
      "password_confirmation": "contraseña"
    }
    ```
  - **Respuesta**:
    ```json
    {
      "message": "Usuario registrado exitosamente."
    }
    ```

###  Gestión de Visitas

- **GET /api/visits**
  - **Descripción**: Obtiene todas las visitas registradas.
  - **Respuesta**:
    ```json
    [
      {
        "id": 1,
        "client_name": "Cliente 1",
        "location": "Lat: 19.4326, Lng: -99.1332",
        "date": "2025-09-18"
      },
      ...
    ]
    ```

- **POST /api/visits**
  - **Descripción**: Crea una nueva visita.
  - **Parámetros**:
    ```json
    {
      "client_name": "Cliente 1",
      "location": "Lat: 19.4326, Lng: -99.1332",
      "date": "2025-09-18"
    }
    ```
  - **Respuesta**:
    ```json
    {
      "message": "Visita creada exitosamente."
    }
    ```

- **PUT /api/visits/{id}**
  - **Descripción**: Actualiza una visita existente.
  - **Parámetros**:
    ```json
    {
      "client_name": "Cliente Actualizado",
      "location": "Lat: 19.4326, Lng: -99.1332",
      "date": "2025-09-19"
    }
    ```
  - **Respuesta**:
    ```json
    {
      "message": "Visita actualizada exitosamente."
    }
    ```

- **DELETE /api/visits/{id}**
  - **Descripción**: Elimina una visita.
  - **Respuesta**:
    ```json
    {
      "message": "Visita eliminada exitosamente."
    }
    ```