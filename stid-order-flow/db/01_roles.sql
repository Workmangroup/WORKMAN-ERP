-- STID ORDER FLOW AI : base et rôles MySQL (phase 1, MIG-01).
-- Exécuter en administrateur. Les mots de passe ne sont PAS dans ce fichier : définir
-- @app_password, @migrate_password et @backup_password avant le script, dans la même session.
-- Pour changer un mot de passe existant, utiliser ALTER USER (CREATE USER IF NOT EXISTS ne le modifie pas).
--
-- Principe moindre privilège :
--   stid_app     : DML seulement (SELECT, INSERT, UPDATE, DELETE). Utilisé par l'API.
--   stid_migrate : DDL pour les migrations. Utilisé seulement au déploiement, jamais par l'API.
--   stid_backup  : lecture seule pour la sauvegarde.
-- Aucun droit SUPER, GRANT OPTION, DROP pour stid_app. Pas de DROP DATABASE ni TRUNCATE (CLAUDE.md : migrations additives).

CREATE DATABASE IF NOT EXISTS stid_order_flow CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

SET @sql = CONCAT('CREATE USER IF NOT EXISTS ''stid_app''@''localhost'' IDENTIFIED BY ''', REPLACE(@app_password, '''', ''''''), '''');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = CONCAT('CREATE USER IF NOT EXISTS ''stid_migrate''@''localhost'' IDENTIFIED BY ''', REPLACE(@migrate_password, '''', ''''''), '''');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = CONCAT('CREATE USER IF NOT EXISTS ''stid_backup''@''localhost'' IDENTIFIED BY ''', REPLACE(@backup_password, '''', ''''''), '''');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

GRANT SELECT, INSERT, UPDATE, DELETE ON stid_order_flow.* TO 'stid_app'@'localhost';
-- Sauvegarde (scripts/backup.sh) : lecture seule, sans PROCESS ni droit global.
GRANT SELECT, SHOW VIEW, TRIGGER, EVENT, LOCK TABLES ON stid_order_flow.* TO 'stid_backup'@'localhost';
GRANT SELECT ON mysql.* TO 'stid_backup'@'localhost';
GRANT CREATE, ALTER, INDEX, REFERENCES, CREATE VIEW, DROP, SELECT, INSERT, UPDATE, DELETE ON stid_order_flow.* TO 'stid_migrate'@'localhost';
FLUSH PRIVILEGES;
