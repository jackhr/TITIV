-- site/0002_villas_url_slug.sql — a fixed URL slug per villa (/villas/<url_slug>).
-- villas.slug (e.g. "Villa_Ordnance") stays as the photo folder name. Renaming a villa in the
-- admin does not change url_slug, so links keep working.

ALTER TABLE villas ADD COLUMN url_slug VARCHAR(100) NULL;

UPDATE villas SET url_slug = LOWER(REPLACE(TRIM(name), ' ', '-')) WHERE url_slug IS NULL;

ALTER TABLE villas ADD UNIQUE KEY villas_url_slug_unique (url_slug);
