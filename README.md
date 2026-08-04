# 📚 Mercado de Libros — Biblioteca Virtual
### Desarrollado para Aeofree | mercado-libros.iceiy.com

---

## 🚀 INSTALACIÓN PASO A PASO

### PASO 1: Configurar la base de datos
1. Abrí **PHPMyAdmin** en: http://sql311.iceiy.com/phpmyadmin
2. Seleccioná la base de datos `icei_41417021_Biblioteca`
3. Hacé clic en la pestaña **SQL**
4. Pegá el contenido del archivo `install.sql` y hacé clic en **Ejecutar**

### PASO 2: Configurar la contraseña
1. Abrí el archivo `includes/config.php`
2. Buscá esta línea:
   ```php
   define('DB_PASS', 'TU_CONTRASEÑA_VPANEL');
   ```
3. Reemplazá `TU_CONTRASEÑA_VPANEL` con tu contraseña real de vPanel

### PASO 3: Subir los archivos
1. Subí TODOS los archivos al directorio raíz de `mercado-libros.iceiy.com`
   - Podés usar el **Administrador de Archivos** de vPanel
   - O conectarte por **FTP** (usa los datos de tu hosting)
2. Asegurate de que la estructura de carpetas sea:
   ```
   /public_html/
   ├── index.php
   ├── home.php
   ├── book.php
   ├── logout.php
   ├── install.sql
   ├── includes/
   │   ├── config.php
   │   └── auth.php
   ├── assets/
   │   └── style.css
   └── admin/
       ├── index.php
       ├── books.php
       ├── users.php
       └── comments.php
   ```

### PASO 4: Iniciar sesión como administrador
- **Email:** `admin@mercado-libros.com`
- **Contraseña:** `password`
- ⚠️ **IMPORTANTE:** Cambiá esta contraseña inmediatamente desde el panel de admin.

---

## 📋 ESTRUCTURA DE ARCHIVOS

| Archivo | Qué hace |
|---------|----------|
| `index.php` | Página de login y registro |
| `home.php` | Galería principal de libros |
| `book.php` | Detalle de libro + comentarios |
| `logout.php` | Cierra la sesión |
| `includes/config.php` | Configuración de la BD |
| `includes/auth.php` | Funciones de autenticación |
| `assets/style.css` | Diseño visual del sitio |
| `admin/index.php` | Dashboard del admin |
| `admin/books.php` | Gestionar libros |
| `admin/users.php` | Gestionar usuarios |
| `admin/comments.php` | Moderar reseñas |
| `install.sql` | Script SQL de instalación |

---

## 🎨 CARACTERÍSTICAS

- ✅ Login y Registro de usuarios
- ✅ Opción "Recordarme" (cookie de 30 días)
- ✅ Contraseñas encriptadas con bcrypt
- ✅ Panel de administrador completo
- ✅ Agregar/editar/eliminar libros
- ✅ Gestión de usuarios y roles
- ✅ Sistema de reseñas con estrellas (1-5)
- ✅ Lista de lectura personal
- ✅ Búsqueda y filtros por género
- ✅ Diseño retro-moderno responsivo
- ✅ Animaciones CSS

---

## 🔒 SEGURIDAD

- Contraseñas hasheadas con `password_hash()` (bcrypt)
- Consultas preparadas (protección contra SQL Injection)
- Escape de HTML en todas las salidas (protección contra XSS)
- Verificación de roles en cada página protegida
- Tokens aleatorios para la función "Recordarme"

---

## 📸 AGREGAR TU LOGO (ver nota separada)

Para agregar un logo en una esquina del sitio, consultá las
instrucciones al final de la respuesta del asistente.
