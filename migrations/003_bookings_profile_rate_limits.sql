-- Professional profile (address, description, hourly rate), bookings and rate limiting.

ALTER TABLE `user_pro`
  ADD COLUMN `description`   TEXT          DEFAULT NULL AFTER `mot_de_passe`,
  ADD COLUMN `tarif_horaire` DECIMAL(6,2)  DEFAULT NULL AFTER `description`,
  ADD COLUMN `adresse`       VARCHAR(150)  DEFAULT NULL AFTER `tarif_horaire`,
  ADD COLUMN `code_postal`   VARCHAR(10)   DEFAULT NULL AFTER `adresse`,
  ADD COLUMN `ville`         VARCHAR(80)   DEFAULT NULL AFTER `code_postal`,
  ADD COLUMN `created_at`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ADD KEY `idx_pro_role` (`role`);

ALTER TABLE `user_part`
  ADD COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

CREATE TABLE IF NOT EXISTS `reservations` (
  `id`            INT          NOT NULL AUTO_INCREMENT,
  `parent_id`     INT          NOT NULL,
  `pro_id`        INT          NOT NULL,
  `enfant_id`     INT          NOT NULL,
  `debut`         DATETIME     NOT NULL,
  `fin`           DATETIME     NOT NULL,
  `tarif_horaire` DECIMAL(6,2) NOT NULL,
  `message`       VARCHAR(500) DEFAULT NULL,
  `statut`        VARCHAR(20)  NOT NULL DEFAULT 'en_attente',
  `payee_le`      DATETIME     DEFAULT NULL,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_resa_pro` (`pro_id`, `debut`),
  KEY `idx_resa_parent` (`parent_id`, `debut`),
  CONSTRAINT `fk_resa_parent` FOREIGN KEY (`parent_id`) REFERENCES `user_part` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_resa_pro` FOREIGN KEY (`pro_id`) REFERENCES `user_pro` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_resa_enfant` FOREIGN KEY (`enfant_id`) REFERENCES `enfants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rate_limits` (
  `id`         BIGINT       NOT NULL AUTO_INCREMENT,
  `bucket`     VARCHAR(190) NOT NULL,
  `created_at` DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_bucket_time` (`bucket`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
