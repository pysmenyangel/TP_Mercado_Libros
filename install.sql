-- ============================================================
-- ARCHIVO: install.sql
-- QUÉ HACE: Crea todas las tablas necesarias en la base de datos.
-- CÓMO USARLO: Abrí PHPMyAdmin → seleccioná tu base de datos
--             → hacé clic en "SQL" → pegá este código → Ejecutar
-- ============================================================

-- ============================================================
-- TABLA: users
-- Guarda la información de cada persona registrada en el sitio.
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`             INT AUTO_INCREMENT PRIMARY KEY,
    `username`       VARCHAR(50)  NOT NULL UNIQUE,
    `email`          VARCHAR(100) NOT NULL UNIQUE,
    `password`       VARCHAR(255) NOT NULL,           -- Contraseña encriptada (hash)
    `role`           ENUM('user','admin') DEFAULT 'user', -- Rol: usuario normal o admin
    `avatar`         VARCHAR(255) DEFAULT NULL,       -- URL de foto de perfil (opcional)
    `remember_token` VARCHAR(64)  DEFAULT NULL,       -- Token para "recordarme"
    `last_login`     DATETIME     DEFAULT NULL,
    `created_at`     DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLA: books
-- Guarda cada libro de la biblioteca virtual.
-- ============================================================
CREATE TABLE IF NOT EXISTS `books` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `title`       VARCHAR(255) NOT NULL,
    `author`      VARCHAR(150) NOT NULL,
    `genre`       VARCHAR(80)  DEFAULT 'General',
    `year`        YEAR         DEFAULT NULL,
    `description` TEXT         DEFAULT NULL,
    `cover_url`   VARCHAR(500) DEFAULT NULL,  -- URL de la portada del libro
    `pdf_url`     VARCHAR(500) DEFAULT NULL,  -- URL al PDF (si está disponible)
    `pages`       INT          DEFAULT NULL,
    `language`    VARCHAR(50)  DEFAULT 'Español',
    `featured`    TINYINT(1)   DEFAULT 0,     -- 1 = libro destacado en portada
    `added_by`    INT          DEFAULT NULL,  -- ID del admin que lo agregó
    `created_at`  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`added_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLA: comments
-- Guarda los comentarios y puntuaciones que los usuarios
-- dejan en cada libro.
-- ============================================================
CREATE TABLE IF NOT EXISTS `comments` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `book_id`    INT  NOT NULL,
    `user_id`    INT  NOT NULL,
    `rating`     TINYINT(1) NOT NULL DEFAULT 5 CHECK (`rating` BETWEEN 1 AND 5), -- Estrellas: 1 a 5
    `comment`    TEXT DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `one_review_per_user` (`book_id`, `user_id`),  -- Un comentario por libro por usuario
    FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLA: reading_list
-- Guarda los libros que cada usuario marca como "guardados"
-- ============================================================
CREATE TABLE IF NOT EXISTS `reading_list` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT NOT NULL,
    `book_id`    INT NOT NULL,
    `status`     ENUM('want_to_read','reading','finished') DEFAULT 'want_to_read',
    `added_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_entry` (`user_id`, `book_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DATOS INICIALES: Un administrador de prueba
-- Usuario: admin@mercado-libros.com
-- Contraseña: Admin1234!  ← CAMBIALA después de instalarlo
-- ============================================================
INSERT IGNORE INTO `users` (username, email, password, role) VALUES 
('Administrador', 'admin@mercado-libros.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- La contraseña encriptada corresponde a: "password" — CAMBIALA en el panel de admin

-- ============================================================
-- DATOS DE EJEMPLO: Algunos libros para empezar
-- ============================================================
INSERT IGNORE INTO `books` (title, author, genre, year, description, cover_url, pages, featured) VALUES
('Cien Años de Soledad', 'Gabriel García Márquez', 'Realismo Mágico', 1967,
 'La historia de la familia Buendía a lo largo de siete generaciones en el pueblo ficticio de Macondo.',
 'https://covers.openlibrary.org/b/id/8231856-L.jpg', 471, 1),

('El Principito', 'Antoine de Saint-Exupéry', 'Fábula', 1943,
 'Un piloto que se estrella en el desierto conoce a un pequeño príncipe venido de un asteroide lejano.',
 'https://covers.openlibrary.org/b/id/8739161-L.jpg', 96, 1),

('1984', 'George Orwell', 'Distopía', 1949,
 'En un futuro totalitario, Winston Smith trabaja en el Ministerio de la Verdad reescribiendo la historia.',
 'https://covers.openlibrary.org/b/id/8575708-L.jpg', 328, 1),

('Don Quijote de la Mancha', 'Miguel de Cervantes', 'Clásico', 1605,
 'Las aventuras de Alonso Quijano, quien enloquece leyendo libros de caballería y decide salir a buscar aventuras.',
 'https://covers.openlibrary.org/b/id/8739244-L.jpg', 1023, 0),

('Rayuela', 'Julio Cortázar', 'Novela Experimental', 1963,
 'Una novela que puede leerse en distintos órdenes, siguiendo las instrucciones del autor o libremente.',
 'https://covers.openlibrary.org/b/id/9255566-L.jpg', 736, 0);
