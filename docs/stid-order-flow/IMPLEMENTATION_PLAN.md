# IMPLEMENTATION_PLAN — STID ORDER FLOW AI

Date : 9 décembre 2026. Plan de phases alignées sur le cahier §11 et sur les lots du registre `docs/erp360/PROJECT_STATE.md`.

**Aucune durée ni budget n'est estimé ici.** Les volumes, les budgets et les délais ne sont pas fournis (`CLAUDE.md`).

## 1. Statut des phases

| Phase | Objet (cahier §11) | Statut |
|---|---|---|
| 0 | Audit de l'existant et mapping | **Validée par le propriétaire** (9 décembre 2026), après un NO GO antérieur. Livrables : `AUDIT_EXISTANT.md`, `ARCHITECTURE.md`, `ADR-STID-001-architecture.md`, `DATA_MODEL.md`, `BUSINESS_RULES.md`, `EXCEL_MAPPING.md`, `SECURITY.md`, `IMPLEMENTATION_PLAN.md`, `TEST_PLAN.md`. Points ouverts transmis en phase 1 : E1, E4, E5, E6 non fournis (noms seulement) ; commandes 34997 et 41712 non saisies dans les Excel ; OPEN-07 à OPEN-09 (`docs/erp360/PROJECT_STATE.md`) ; rendu Next.js sur OVH mutualisé à trancher ; mapping cellule à cellule non établi pour les 4 fichiers manquants. La phase 1 démarre seulement sur ordre explicite |
| 1 | Socle technique et authentification | **En cours.** D1 tranchée. Fait : squelette Laravel 12 API seule ; `/api/health` ; authentification Sanctum (login, me, logout), refus par défaut, verrouillage après 5 échecs, jetons de 30 min fixes ; `ForceJsonResponse` (réponses JSON sur l'API). **Vérifié sur MySQL 8.0 local :** rôles `stid_app` (DML seul, refus du DDL et du DROP DATABASE confirmés), `stid_migrate` (DDL), `stid_backup` (lecture) ; 4 migrations appliquées ; parcours login/me/logout/verrou exécuté sur l'API servie ; sauvegarde réussie, échec sans fichier produit, restauration dans une base temporaire identique (10 tables, même empreinte). **Tests : 7 tests Feature réussis sur MySQL 8.0** (base de test dédiée, supprimée ensuite) ; suite complète de 8 tests réussie. **Non fait :** MFA (D-S1) ; PHP 8.4 (PHP 8.3 seul disponible ; dépôts PHP 8.4 bloqués par le proxy : à autoriser si nécessaire) ; sauvegarde sur l'hébergement OVH réel (droits à confirmer, car MySQL OVH n'est pas testé) ; MySQL 8.0 local n'est pas la version OVH |
| 2 | Multi-sociétés et multiclients | En attente du lot L1 (OPEN-01, OPEN-02) |
| 3 | Réception documentaire | Non commencée |
| 4 | Extraction IA et OCR | Non commencée. Bloquée par D-S3 et les PDF |
| 5 | Validation et contrôles | Non commencée. Bloquée par BM-01 à BM-07 |
| 6 | Excel Mapping Builder | Non commencée. Bloquée par les fichiers Excel (`EXCEL_MAPPING.md`) |
| 7 | Commandes, versions et anomalies | Non commencée |
| 8 | Planning commercial et production | Non commencée |
| 9 | Suivi industriel et export | Non commencée |
| 10 | Automatisation e-mail | Non commencée |
| 11 | Dashboard et assistant IA | Non commencée |
| 12 | Tests et recette | Non commencée |
| 13 | Déploiement OVH | Non commencée. Bloquée par la vérification OVH (`ARCHITECTURE.md` §4) |

## 2. Lien avec le registre existant

Le registre `PROJECT_STATE.md` décrit les lots L0 à L3 de WORKMAN ERP 360. Les phases du cahier s'y intègrent comme suit :

| Phase cahier | Lot du registre | Commentaire |
|---|---|---|
| 1 | L2 (rôle PostgreSQL minimal, CORS) | Une partie du socle existe. Ne pas le refaire |
| 2 | L1 (sociétés, sites, rattachements) | **Prérequis.** Créer STID EXPORT (OPEN-01) |
| 2 | L3 (entrepôts par site) | Concerne la visibilité des entrepôts, pas le flux commande |

Le lot L1 doit être terminé avant toute phase 2. Sans cela, les tests d'isolation de la phase 12 sont impossibles.

## 3. Ordre proposé après validation

Ordre conforme à la priorité MVP du cahier §12 :

1. **Configuration dynamique des clients export** : paramètres d'extraction, mappings (phases 2 et 5, partie configuration).
2. **Import des bons de commande PDF** : phases 3 et 4.
3. **Extraction des articles et tailles** : phase 4, avec les grilles de tailles (`DATA_MODEL.md` §3.2).
4. **Contrôle et validation par le chef de projet** : phase 5.
5. **Mapping dynamique des Excel** : phase 6.
6. **Synchronisation sans ressaisie** : phases 6 et 7.

## 4. Conditions de passage (GO) par phase

Une phase ne passe à la suivante qu'après une **validation explicite** du propriétaire (cahier §11). Elle ne peut être déclarée réussie qu'avec des tests réellement exécutés (`TEST_PLAN.md`).

| Phase | Condition de passage |
|---|---|
| 0 | Les 9 documents validés. **Fichiers PDF et Excel reçus et analysés.** D1 tranchée |
| 1 | D1 tranchée et justifiée par écrit. Rôle PostgreSQL minimal, ou équivalent, en place. Sauvegarde et restauration testées (MIG-01) |
| 2 | Lot L1 livré. Tests négatifs multi-sociétés passés |
| 3 | Dépôt de document testé : doublon détecté, original conservé avec empreinte |
| 4 | D-S3 tranchée. Taux d'extraction mesuré sur les 3 PDF de référence |
| 5 | BM-01 à BM-07 tranchées. RG01 à RG20 testées |
| 6 | Test de fidélité du mapping sur copies des 6 Excel passé. Restauration testée |
| 7 | Une révision est comparée et validée. Aucune écriture sans validation |
| 8 à 11 | Tests de non-régression des phases précédentes passés |
| 12 | Tous les critères du cahier §11 démontrés |
| 13 | Vérification OVH faite sur l'offre réelle. Décision GO ou NO GO |

## 5. Dépendances bloquantes

| Bloquant | Phases touchées | Qui doit répondre |
|---|---|---|
| Fichiers PDF et Excel non reçus | 0, 3 à 6, 12 | Propriétaire, service commercial |
| D1 : pile technique | 1 à 13 | Direction, service informatique |
| OPEN-01 et OPEN-02 : sociétés et sites | 2, 12 | Direction, administration |
| D-S3 : fournisseur d'IA | 4, 11 | Direction, juridique |
| D-S1, D-S2 : MFA, antivirus | 1, 13 | Service informatique |
| BM-01 à BM-07 : règles métier | 5, 7 | Responsables commerciaux et production |
| Vérification OVH | 1, 13 | Service informatique |

## 6. Ce que cette phase ne fait pas

- Pas de code applicatif.
- Pas de migration.
- Pas d'API nouvelle.
- Pas d'écran.
- Pas de déploiement, pas de commit, pas de push.
