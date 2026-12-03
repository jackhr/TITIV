-- site/0001_baseline.sql — the TITIV tables as they exist on the live database (MariaDB 10.11),
-- read from the live server on 2026-12-02 with SHOW CREATE TABLE (structure only, no data).
-- Tables are ordered so the foreign keys resolve on an empty database.
--
-- Quirks kept as they are on live (fix them in later, additive migrations if ever needed):
--   * the tables are spelt "ammenities"; ammenity_types is latin1; villas_ammenities is MyISAM
--   * villas.price_per_night, villas.address_short and villas.intro are not used by the code
--   * minimum_stays.minimum is free text ("2 nights (7 nights during …)"); cost is FLOAT
--
-- On the live server these tables already exist, so this file must NOT be run there. Record it
-- as applied instead:   php core/bin/migrate.php --mark-applied=site/0001_baseline.sql

CREATE TABLE `ammenity_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `ammenities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ammenity_type` (`type_id`),
  CONSTRAINT `fk_ammenity_type` FOREIGN KEY (`type_id`) REFERENCES `ammenity_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

CREATE TABLE `villas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `price_per_night` float NOT NULL DEFAULT 0,
  `description` varchar(500) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `address_short` text DEFAULT NULL,
  `bedrooms` int(11) NOT NULL DEFAULT 0,
  `guests` int(11) NOT NULL DEFAULT 0,
  `beds` int(11) NOT NULL DEFAULT 0,
  `baths` int(11) NOT NULL DEFAULT 0,
  `slug` varchar(100) DEFAULT NULL,
  `intro` text DEFAULT NULL,
  `img_slug_1` text DEFAULT NULL,
  `img_slug_2` text DEFAULT NULL,
  `img_slug_3` text DEFAULT NULL,
  `policies` text DEFAULT NULL,
  `booking_dot_com_link` text DEFAULT NULL,
  `air_bnb_link` text DEFAULT NULL,
  `address_link` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

CREATE TABLE `minimum_stays` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dates` text DEFAULT NULL,
  `cost` float DEFAULT NULL,
  `minimum` text DEFAULT NULL,
  `villa_id` int(11) NOT NULL,
  `date_order` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_villas` (`villa_id`),
  CONSTRAINT `fk_villas` FOREIGN KEY (`villa_id`) REFERENCES `villas` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

CREATE TABLE `villas_ammenities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `villa_id` int(11) NOT NULL,
  `ammenity_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `compound_index` (`villa_id`,`ammenity_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
