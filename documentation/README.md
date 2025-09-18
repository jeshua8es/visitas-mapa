# Visits CRUD App - Sistema de Gestión de Visitas Geolocalizadas

![Laravel](https://img.shields.io/badge/Laravel-10+-FF2D20?style=for-the-badge&logo=laravel)
![Vue.js](https://img.shields.io/badge/Vue.js-3.4+-4FC08D?style=for-the-badge&logo=vue.js)
![JWT](https://img.shields.io/badge/JWT-Auth-000000?style=for-the-badge&logo=json-web-tokens)
![Leaflet](https://img.shields.io/badge/Leaflet-Maps-199900?style=for-the-badge&logo=leaflet)

Sistema completo para gestión de visitas clientes con geolocalización, construido con Laravel, Vue.js y Leaflet.

## Características Principales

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