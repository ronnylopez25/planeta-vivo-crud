# Planeta Vivo — Sistema Web CRUD Administrativo, Roles y Auditoría (PHP 8 + MySQL PDO)

[![PHP 8](https://img.shields.io/badge/PHP_8-Strict_Types_%2B_PDO-777bb4?style=for-the-badge&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-UTF8MB4_Relacional-4479a1?style=for-the-badge&logo=mysql)](https://www.mysql.com/)
[![Seguridad](https://img.shields.io/badge/Seguridad-RBAC_%2B_Auditoría-10b981?style=for-the-badge)](#)

Sistema web administrativo y portal comunitario desarrollado en **PHP 8 nativo con tipado estricto (`strict_types=1`) y MySQL (PDO)** para la gestión integral de áreas verdes, programación de mantenimientos, administración de usuarios por roles y trazabilidad completa mediante bitácora de auditoría.

---

## 🎯 Problema que Resuelve

Organizaciones comunitarias, alcaldías e instituciones necesitan administrar inventarios operativos (espacios, cuadrillas, mantenimientos y responsables) con control estricto de quién crea, edita o elimina cada registro, sin depender de frameworks pesados y pudiendo alojarse en cualquier servidor LAMP/VPS estándar.

---

## ✨ Funcionalidades Clave

- **CRUD Dinámico Multi-Entidad (`index.php`, `crear.php`, `editar.php`, `eliminar.php`):** Gestión completa con buscador filtrado, validaciones del lado del servidor y protección contra inyección SQL mediante sentencias preparadas reales (`PDO::ATTR_EMULATE_PREPARES => false`).
- **Autenticación y Control de Acceso Basado en Roles (RBAC):**
  - Registro e inicio de sesión con hash criptográfico `password_hash(..., PASSWORD_DEFAULT)`.
  - Cookies de sesión endurecidas (`HttpOnly`, `SameSite=Lax`, detección dinámica de `Secure` en HTTPS).
  - Separación de permisos entre rol `admin` (gestión de usuarios en `usuarios.php` y auditoría) y rol `usuario` operativo.
- **Bitácora de Auditoría (`auditoria.php`):** Registro histórico de operaciones críticas del sistema para trazabilidad administrativa.
- **Landing Pública con Métricas en Tiempo Real:** Portal informativo para visitantes que consulta indicadores activos directamente desde MySQL antes de iniciar sesión.

---

## 🛠️ Stack Tecnológico

- **Backend:** PHP 8+ (`declare(strict_types=1)`), PDO MySQL, arquitectura modular (`conexion.php`, `funciones.php`).
- **Base de Datos:** MySQL / MariaDB (`utf8mb4`) — incluye esquema relacional completo (`Planeta_Vivo_alpha.sql`), migraciones (`migracion_usuarios.sql`) y seeder CLI seguro (`seed_usuarios.php`).
- **Frontend:** HTML5 semántico, CSS3 responsive moderno sin dependencias externas (`assets/css/styles.css`), iconografía SVG optimizada.

---

## 🚀 Instalación Rápida (XAMPP / LAMP / Docker)

1. **Clonar el repositorio en tu directorio web:**
   ```bash
   git clone https://github.com/ronnylopez25/planeta-vivo-crud.git
   ```
2. **Importar la base de datos MySQL:**
   Importa `Planeta_Vivo_alpha.sql` (crea la base de datos `gestion_areas_verdes` y sus tablas relacionales).
3. **Configurar variables de entorno (opcional si usas valores locales por defecto):**
   Revisa `.env.example` (`DB_HOST`, `DB_USER`, `DB_PASSWORD`).
4. **Generar usuarios iniciales desde terminal (bloqueado vía navegador por seguridad):**
   ```bash
   php seed_usuarios.php
   ```

---

## 👨‍💻 Autor

**Ronny López** — Desarrollador Web Full-Stack, PWAs y Aplicaciones Android  
- GitHub: [@ronnylopez25](https://github.com/ronnylopez25)  
- Contacto directo (WhatsApp): [+58 414-2047037](https://wa.me/584142047037)
