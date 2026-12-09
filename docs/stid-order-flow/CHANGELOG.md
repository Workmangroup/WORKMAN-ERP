# CHANGELOG — STID ORDER FLOW AI

Format : une entrée par livrable. Les versions suivent les phases du cahier.

## [Non publié]

- Phase 0 : fichiers PDF et Excel de référence à fournir (voir `EXCEL_MAPPING.md`).
- Phase 0 : décision D1 sur l'architecture (voir `ARCHITECTURE.md`).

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
