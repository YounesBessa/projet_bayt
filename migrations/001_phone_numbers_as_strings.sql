-- Phone numbers were stored as INT, which dropped the leading 0 (the views re-added it).
-- Store them as strings and restore the leading 0 of existing values.

ALTER TABLE `user_part` MODIFY `tel_portable` VARCHAR(20) NULL, MODIFY `tel_fixe` VARCHAR(20) NULL;
ALTER TABLE `user_pro`  MODIFY `tel_portable` VARCHAR(20) NULL, MODIFY `tel_fixe` VARCHAR(20) NULL;
ALTER TABLE `enfants`   MODIFY `tel_1` VARCHAR(20) NULL, MODIFY `tel_2` VARCHAR(20) NULL;

UPDATE `user_part` SET `tel_portable` = NULL WHERE `tel_portable` IN ('', '0');
UPDATE `user_part` SET `tel_fixe`     = NULL WHERE `tel_fixe`     IN ('', '0');
UPDATE `user_pro`  SET `tel_portable` = NULL WHERE `tel_portable` IN ('', '0');
UPDATE `user_pro`  SET `tel_fixe`     = NULL WHERE `tel_fixe`     IN ('', '0');
UPDATE `enfants`   SET `tel_1`        = NULL WHERE `tel_1`        IN ('', '0');
UPDATE `enfants`   SET `tel_2`        = NULL WHERE `tel_2`        IN ('', '0');

UPDATE `user_part` SET `tel_portable` = CONCAT('0', `tel_portable`) WHERE `tel_portable` NOT LIKE '0%' AND CHAR_LENGTH(`tel_portable`) = 9;
UPDATE `user_part` SET `tel_fixe`     = CONCAT('0', `tel_fixe`)     WHERE `tel_fixe`     NOT LIKE '0%' AND CHAR_LENGTH(`tel_fixe`) = 9;
UPDATE `user_pro`  SET `tel_portable` = CONCAT('0', `tel_portable`) WHERE `tel_portable` NOT LIKE '0%' AND CHAR_LENGTH(`tel_portable`) = 9;
UPDATE `user_pro`  SET `tel_fixe`     = CONCAT('0', `tel_fixe`)     WHERE `tel_fixe`     NOT LIKE '0%' AND CHAR_LENGTH(`tel_fixe`) = 9;
UPDATE `enfants`   SET `tel_1`        = CONCAT('0', `tel_1`)        WHERE `tel_1`        NOT LIKE '0%' AND CHAR_LENGTH(`tel_1`) = 9;
UPDATE `enfants`   SET `tel_2`        = CONCAT('0', `tel_2`)        WHERE `tel_2`        NOT LIKE '0%' AND CHAR_LENGTH(`tel_2`) = 9;
