# CHANGELOG — STID ORDER FLOW AI

Format : une entrée par livrable. Les versions suivent les phases du cahier.

## [Non publié]

- Phase 1 : passée sur tests locaux (MySQL 8.0, PHP 8.4). Sauvegarde et restauration à refaire sur l'hébergement OVH avant la mise en production (phase 13).

- Phase 0 : validée par le propriétaire (9 décembre 2026). Points ouverts reportés en phase 1 : E1, E4, E5, E6 à fournir ; commandes 34997 et 41712 à saisir ; rendu Next.js sur OVH à trancher (voir `ARCHITECTURE.md`, `ADR-STID-001-architecture.md`).

## [0.0.2] — 2026-12-09 — Analyse des fichiers de référence reçus

### Ajouté

- `REFERENCE_FILES_ANALYSIS.md` : analyse en lecture seule de 3 PDF (dont 1 scanné) et 2 Excel, avec références de cellules, recalculs, et 15 points à trancher (R-01 à R-15).

### Modifié

- `EXCEL_MAPPING.md` : statut passé de « bloqué » à « partiel ». Inventaire mis à jour (P1 à P3, E2, E3 reçus).
- `TEST_PLAN.md` : valeurs de référence vérifiées à la lecture. Les tests logiciels restent non exécutés.

### Constats principaux

- Les totaux des PDF concordent avec le cahier : 650, 160 et 100 pièces ; 1 803,20 € et 675,00 €.
- KM CONCEPT est client : le document est une commande de KM Concept à STID EXPORT, conforme au cahier (R-01 clos). Une première lecture avait inversé le sens ; corrigée.
- Les commandes 34997 et 41712 ne figurent pas dans les Excel reçus.
- Deux totaux Excel excluent des lignes (E2 : 60 pièces ; E2 « MISSING » : 172 pièces).

### Non modifié

- Aucun fichier original. Aucun code. Aucun commit.

## [0.0.1] — 2026-12-09 — Phase 0, partielle

### Ajouté

- `AUDIT_EXISTANT.md` : inventaire des capacités, écarts G-01 à G-13, anomalies A-01 à A-09, constat par module.
- `ARCHITECTURE.md` : options A, B et C, décision D1 proposée, vérification OVH partielle.
- `DATA_MODEL.md` : correspondance avec le cahier §8, tables nouvelles proposées.
- `BUSINESS_RULES.md` : RG01 à RG20, état dans le dépôt, décisions métier BM-01 à BM-07.
- `EXCEL_MAPPING.md` : inventaire attendu, grille d'inventaire, exigences du module M12. **Bloqué** : fichiers non reçus.
- `SECURITY.md` : conformité au cahier §10, risques R-S1 à R-S4, décisions D-S1 à D-S3.
- `IMPLEMENTATION_PLAN.md` : phases 0 à 13, conditions de passage, dépendances bloquantes.
- `TEST_PLAN.md` : tests de référence, tests par domaine, clients fictifs, harnais existant. **Aucun test exécuté.**

### Modifié

- `docs/erp360/PROJECT_STATE.md` : trois points ouverts ajoutés à la section 3.

### Non modifié

- Aucun code applicatif, aucune migration, aucune route API, aucun écran.
- Aucun fichier original modifié. Le cahier `.docx` n'a pas été copié dans le dépôt.
- Aucun commit, aucun push.

### Constats bloquants

- Les 3 PDF et les 6 Excel du cahier ne sont pas présents dans l'environnement.
- Aucune base vivante interrogée (Docker indisponible).
