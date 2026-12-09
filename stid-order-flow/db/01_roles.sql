-- STID ORDER FLOW AI : base et rôles MySQL (phase 1, MIG-01).
-- Exécuter une fois, en administrateur. Les mots de passe ne sont PAS dans ce fichier :
-- passer les variables @app_password et @migrate_password à l'exécution.
--   mysql -uroot --execute="SET @app_password='...'; SET @migrate_password='...';" < db/01_roles.sql
--
-- Principe moindre privilège :
--   stid_app     : DML seulement (SELECT, INSERT, UPDATE, DELETE). Utilisé par l'API.
--   stid_migrate : DDL pour les migrations. Utilisé seulement au déploiement, jamais par l'API.
-- Aucun droit SUPER, GRANT OPTION, DROP pour stid_app. Pas de DROP DATABASE ni TRUNCATE (CLAUDE.md : migrations additives).

CREATE DATABASE IF NOT EXISTS stid_order_flow CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

SET @sql = CONCAT('CREATE USER IF NOT EXISTS ''stid_app''@''localhost'' IDENTIFIED BY ''', REPLACE(@app_password, '''', ''''''), '''');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = CONCAT('CREATE USER IF NOT EXISTS ''stid_migrate''@''localhost'' IDENTIFIED BY ''', REPLACE(@migrate_password, '''', ''''''), '''');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

GRANT SELECT, INSERT, UPDATE, DELETE ON stid_order_flow.* TO 'stid_app'@'localhost';
GRANT CREATE, ALTER, INDEX, REFERENCES, CREATE VIEW, DROP, SELECT, INSERT, UPDATE, DELETE ON stid_order_flow.* TO 'stid_migrate'@'localhost';
FLUSH PRIVILEGES;
