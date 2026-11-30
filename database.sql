-- BAYT - database schema
-- Reconstructed from the models, controllers and forms (the original project did not ship a SQL file).
-- Column names match the form field names, because Core\Model\Model::create() inserts the
-- submitted form fields as-is.
--
-- Usage: mysql -u root -p < database.sql   (or import it from phpMyAdmin)

CREATE DATABASE IF NOT EXISTS `bayt` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `bayt`;

-- Parents (App\Model\UserModelParent, form App/Views/auth/signup_parent.php)
CREATE TABLE IF NOT EXISTS `user_part` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `nom`          VARCHAR(50)  NOT NULL,
  `prenom`       VARCHAR(50)  NOT NULL,
  `tel_portable` INT(11)      DEFAULT NULL, -- stored without the leading 0, views prepend it
  `tel_fixe`     INT(11)      DEFAULT NULL,
  `email`        VARCHAR(200) NOT NULL,
  `mot_de_passe` VARCHAR(255) NOT NULL,
  `role`         VARCHAR(20)  NOT NULL DEFAULT 'parent',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_part_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Childcare professionals (App\Model\UserModelPro / LocalisationModel, form signup_pro.php)
CREATE TABLE IF NOT EXISTS `user_pro` (
  `id`             INT(11)      NOT NULL AUTO_INCREMENT,
  `nom`            VARCHAR(50)  NOT NULL,
  `prenom`         VARCHAR(50)  NOT NULL,
  `nom_entreprise` VARCHAR(50)  DEFAULT NULL, -- for nurseries ("crèche")
  `role`           VARCHAR(20)  NOT NULL,     -- 'creche', 'assistantemater' or 'babysitter'
  `tel_portable`   INT(11)      DEFAULT NULL,
  `tel_fixe`       INT(11)      DEFAULT NULL,
  `email`          VARCHAR(200) NOT NULL,
  `mot_de_passe`   VARCHAR(255) NOT NULL,
  `lat`            DECIMAL(10,7) DEFAULT NULL, -- set from the dashboard "Localisation" page
  `lon`            DECIMAL(10,7) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pro_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Children registered by a parent (App\Model\KidModel, form App/Views/kid.php)
CREATE TABLE IF NOT EXISTS `enfants` (
  `id`             INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`        INT(11)      NOT NULL, -- user_part.id
  `nom`            VARCHAR(25)  NOT NULL,
  `prenom`         VARCHAR(25)  NOT NULL,
  `date_naissance` DATE         NOT NULL,
  `prob_medicaux`  TEXT         DEFAULT NULL,
  `allergies`      TEXT         DEFAULT NULL,
  `personne_1`     VARCHAR(25)  NOT NULL,  -- emergency contacts
  `tel_1`          INT(11)      DEFAULT NULL,
  `personne_2`     VARCHAR(25)  DEFAULT NULL,
  `tel_2`          INT(11)      DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_enfants_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
