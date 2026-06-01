# EventHub - Plataforma de Gestión de Eventos Académicos y Tecnológicos

## Descripción

EventHub es una aplicación web desarrollada para la gestión de eventos académicos y tecnológicos. Permite a estudiantes y docentes registrarse, iniciar sesión, consultar eventos, realizar inscripciones y administrar la asistencia a los eventos.

El proyecto fue desarrollado utilizando React para el frontend, Laravel para el backend y PostgreSQL como sistema gestor de bases de datos.

---

## Tecnologías utilizadas

### Frontend

* React
* React Router DOM
* Axios
* Bootstrap

### Backend

* Laravel 13
* Laravel Sanctum
* PHP

### Base de Datos

* PostgreSQL

---

## Funcionalidades implementadas

### Autenticación

* Registro de usuarios
* Inicio de sesión
* Cierre de sesión
* Gestión de tokens mediante Laravel Sanctum

### Roles

#### Administrador

* Crear eventos
* Editar eventos
* Eliminar eventos
* Gestionar asistencias
* Consultar estadísticas

#### Participante

* Consultar eventos
* Inscribirse a eventos
* Cancelar inscripciones

### Gestión de Eventos

* Crear eventos
* Consultar eventos
* Actualizar eventos
* Eliminar eventos

### Gestión de Inscripciones

* Inscripción a eventos
* Cancelación de inscripción
* Validación de cupos disponibles
* Prevención de inscripciones duplicadas

### Gestión de Asistencia

* Visualización de participantes inscritos
* Registro de asistencia por parte del administrador
* Confirmación antes de marcar asistencia

### Seguridad

* Middleware personalizado para administradores
* Protección de rutas mediante Laravel Sanctum
* Restricción de operaciones según rol
* Validaciones en frontend y backend

---

## Modelo de Base de Datos

### Users

* id
* name
* email
* password
* role

### Events

* id
* title
* description
* event_date
* location
* capacity
* created_by

### Registrations

* id
* user_id
* event_id
* attended

---

## API REST

### Autenticación

POST /api/register

POST /api/login

POST /api/logout

### Eventos

GET /api/events

GET /api/events/{id}

POST /api/events

PUT /api/events/{id}

DELETE /api/events/{id}

### Inscripciones

POST /api/events/{event}/register

DELETE /api/events/{event}/register

### Asistencia

GET /api/registrations

PUT /api/registrations/{registration}/attendance

---

## Características Destacadas

* Arquitectura cliente-servidor.
* API RESTful.
* Persistencia de datos con PostgreSQL.
* Autenticación basada en tokens.
* Control de acceso basado en roles.
* Gestión de asistencia.
* Validación de capacidad de eventos.
* Protección contra acceso no autorizado.

---

## Autores

Carlos Daniel Cuellar Antury

Universidad del Cauca

Desarrollo de Aplicaciones Web
