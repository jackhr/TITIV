-- site/0003_villa_photos.sql — villa photo order and alt text (replaces "order = file name").
-- Files live in public/uploads/villas/<villas.slug>/{original,1500,2000,3000}/<filename>.
-- Fill it once from the existing files with: php app/bin/import-villa-photos.php

CREATE TABLE villa_photos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    villa_id INT NOT NULL,
    filename VARCHAR(191) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    alt VARCHAR(255) NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL,
    KEY villa_photos_order (villa_id, sort_order),
    UNIQUE KEY villa_photos_file (villa_id, filename),
    CONSTRAINT fk_villa_photos_villa FOREIGN KEY (villa_id) REFERENCES villas (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
