-- BAYT - database schema (MySQL 8 / MariaDB 10.6+)
--
-- Fresh install:   php bin/reset.php            (schema + demo data, wipes everything)
--                  php bin/reset.php --no-seed  (schema only)
--   or by hand:    mysql -u root -p -e "CREATE DATABASE bayt CHARACTER SET utf8mb4"
--                  mysql -u root -p bayt < database.sql
-- Existing 2021 database: php bin/migrate.php (applies migrations/*.sql)
--
-- Text is stored raw (not HTML-encoded): the views escape on output with e().
-- Phone numbers are strings of 10 digits ("0639981234"), so the leading 0 is kept.

SET NAMES utf8mb4;

-- Parents (App\Model\UserModelParent)
CREATE TABLE IF NOT EXISTS `user_part` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `nom`          VARCHAR(50)  NOT NULL,
  `prenom`       VARCHAR(50)  NOT NULL,
  `tel_portable` VARCHAR(20)  DEFAULT NULL,
  `tel_fixe`     VARCHAR(20)  DEFAULT NULL,
  `email`        VARCHAR(200) NOT NULL,
  `mot_de_passe` VARCHAR(255) NOT NULL,
  `role`         VARCHAR(20)  NOT NULL DEFAULT 'parent',
  `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_part_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Childcare professionals (App\Model\UserModelPro)
CREATE TABLE IF NOT EXISTS `user_pro` (
  `id`             INT           NOT NULL AUTO_INCREMENT,
  `nom`            VARCHAR(50)   NOT NULL,
  `prenom`         VARCHAR(50)   NOT NULL,
  `nom_entreprise` VARCHAR(50)   DEFAULT NULL,  -- nurseries ("crèche")
  `role`           VARCHAR(20)   NOT NULL,      -- 'creche', 'assistantemater' or 'babysitter'
  `tel_portable`   VARCHAR(20)   DEFAULT NULL,
  `tel_fixe`       VARCHAR(20)   DEFAULT NULL,
  `email`          VARCHAR(200)  NOT NULL,
  `mot_de_passe`   VARCHAR(255)  NOT NULL,
  `description`    TEXT          DEFAULT NULL,
  `tarif_horaire`  DECIMAL(6,2)  DEFAULT NULL,  -- euros per hour
  `adresse`        VARCHAR(150)  DEFAULT NULL,  -- set from the dashboard "Localisation" page
  `code_postal`    VARCHAR(10)   DEFAULT NULL,
  `ville`          VARCHAR(80)   DEFAULT NULL,
  `lat`            DECIMAL(10,7) DEFAULT NULL,
  `lon`            DECIMAL(10,7) DEFAULT NULL,
  `created_at`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pro_email` (`email`),
  KEY `idx_pro_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Children registered by a parent (App\Model\KidModel)
CREATE TABLE IF NOT EXISTS `enfants` (
  `id`             INT          NOT NULL AUTO_INCREMENT,
  `user_id`        INT          NOT NULL,       -- user_part.id
  `nom`            VARCHAR(25)  NOT NULL,
  `prenom`         VARCHAR(25)  NOT NULL,
  `date_naissance` DATE         NOT NULL,
  `prob_medicaux`  TEXT         DEFAULT NULL,
  `allergies`      TEXT         DEFAULT NULL,
  `personne_1`     VARCHAR(25)  NOT NULL,       -- emergency contacts
  `tel_1`          VARCHAR(20)  DEFAULT NULL,
  `personne_2`     VARCHAR(25)  DEFAULT NULL,
  `tel_2`          VARCHAR(20)  DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_enfants_user` (`user_id`),
  CONSTRAINT `fk_enfants_parent` FOREIGN KEY (`user_id`) REFERENCES `user_part` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Childcare bookings (App\Model\BookingModel): parent requests, professional accepts or declines.
-- A confirmed booking whose end is in the past is "done" and appears in the pro's invoices and the
-- parent's payments; the pro marks it as paid (payee_le).
CREATE TABLE IF NOT EXISTS `reservations` (
  `id`            INT          NOT NULL AUTO_INCREMENT,
  `parent_id`     INT          NOT NULL,
  `pro_id`        INT          NOT NULL,
  `enfant_id`     INT          NOT NULL,
  `debut`         DATETIME     NOT NULL,
  `fin`           DATETIME     NOT NULL,
  `tarif_horaire` DECIMAL(6,2) NOT NULL,        -- rate copied at booking time
  `message`       VARCHAR(500) DEFAULT NULL,
  `statut`        VARCHAR(20)  NOT NULL DEFAULT 'en_attente', -- en_attente, confirmee, refusee, annulee
  `payee_le`      DATETIME     DEFAULT NULL,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_resa_pro` (`pro_id`, `debut`),
  KEY `idx_resa_parent` (`parent_id`, `debut`),
  CONSTRAINT `fk_resa_parent` FOREIGN KEY (`parent_id`) REFERENCES `user_part` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_resa_pro` FOREIGN KEY (`pro_id`) REFERENCES `user_pro` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_resa_enfant` FOREIGN KEY (`enfant_id`) REFERENCES `enfants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Login / sign-up rate limiting (Core\RateLimiter)
CREATE TABLE IF NOT EXISTS `rate_limits` (
  `id`         BIGINT       NOT NULL AUTO_INCREMENT,
  `bucket`     VARCHAR(190) NOT NULL,
  `created_at` DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_bucket_time` (`bucket`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Applied migrations (bin/migrate.php). A fresh schema already includes all of them.
CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `name`       VARCHAR(190) NOT NULL,
  `applied_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `schema_migrations` (`name`) VALUES
  ('001_phone_numbers_as_strings.sql'),
  ('002_decode_html_entities.sql'),
  ('003_bookings_profile_rate_limits.sql');
