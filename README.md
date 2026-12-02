# SiMEP — Sistema de Monitoreo y Evaluación de Proyectos

Sistema web de gestión académica orientado al seguimiento, carga, evaluación y generación de reportes de proyectos, migrado desde PHP procedural hacia una arquitectura moderna sobre **Laravel 13**.

---

## Stack Tecnológico

* **Backend:** PHP 8.3.14 / Laravel 13.44.1
* **Base de Datos:** MySQL (esquema heredado integrado mediante Eloquent ORM)
* **Frontend:** Motor de plantillas Blade, Bootstrap, JavaScript / AJAX
* **Entorno Local:** WAMP / Apache + Composer

---

## Arquitectura y Patrones de Diseño

El sistema implementa una arquitectura desacoplada siguiendo los estándares de Laravel:

* **MVC (Model-View-Controller):** Separación estricta entre la capa de acceso a datos (`app/Models`), la lógica de negocio y control de flujo (`app/Http/Controllers`) y la presentación (`resources/views`).
* **Active Record (Eloquent ORM):** Mapeo objeto-relacional configurado sobre las tablas y claves primarias existentes en MySQL para consultas seguras y expresivas.
* **Front Controller:** Punto único de entrada (`public/index.php`) que centraliza el enrutamiento HTTP (`routes/web.php`), middleware y gestión de sesiones.
* **PRG (Post / Redirect / Get):** Implementado en el procesamiento de formularios para evitar reenvíos duplicados al recargar la página y mantener mensajes de estado consistentes.

---

## Módulos Principales

* **Autenticación y Control de Acceso:** Gestión de sesiones de usuario y permisos según rol.
* **Dashboard:** Panel principal con resumen general y acceso rápido a las funcionalidades del sistema.
* **Gestión y Carga de Proyectos:** Alta, consulta, edición y eliminación controlada de proyectos académicos.
* **Reportes Dinámicos (AJAX):** Consulta asíncrona y generación de reportes sin recarga completa de la interfaz.

---

## Instalación y Configuración Local

1. **Clonar el repositorio:**
   ```bash
   git clone [https://github.com/yolanda-bringas23/simep.git](https://github.com/yolanda-bringas23/simep.git)
   cd simep