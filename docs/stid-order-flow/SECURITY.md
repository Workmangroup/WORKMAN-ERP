# SECURITY — STID ORDER FLOW AI

Date : 9 décembre 2026. Ce document confronte les exigences de sécurité du cahier (§10) et des règles `CLAUDE.md` à l'état du dépôt.

**Légende :** Conforme = appliqué et vérifié dans le code ou les migrations. Partiel = appliqué en partie. Absent = non implémenté. À vérifier = pas de preuve suffisante dans cette phase.

## 1. Tableau de conformité

| Exigence | État | Preuve | Action |
|---|---|---|---|
| HTTPS | À vérifier | Aucune configuration de production dans le dépôt | Vérifier lors du déploiement OVH |
| Authentification sécurisée | Partiel | Supabase Auth, vérification du jeton ES256 par JWKS (`docs/ADR-001-architecture-fullweb.md`) | Conserver |
| Verrouillage et délai d'inactivité | Conforme (configuration) | `web/.env.example:11-13` : `AUTH_IDLE_TIMEOUT_MINUTES=30`, `AUTH_MAX_FAILED_ATTEMPTS=5`, `AUTH_LOCKOUT_MINUTES=15` | Vérifier l'application effective |
| MFA pour comptes sensibles | Absent | Matrice `SEC-01` | Décision requise (D-S1) |
| RBAC côté serveur | Partiel | `private.has_perm` (`0001_auth_core.sql:107`), RLS, `set local role authenticated` (ADR-001) | Ajouter les permissions STID (G-13) |
| Isolation multi-sociétés | Partiel | `company_id` et RLS sur les tables. **Une seule société en base** | Tests négatifs obligatoires après le lot L1 |
| Accès aux prix distinct | Absent (G-13) | Aucun code de permission dédié au prix de vente. Coûts : `costs.read` | Créer une permission dédiée prix de vente. Lecture du prix via `variants.read` à vérifier |
| Stockage hors accès public | Conforme (à vérifier en configuration) | Bucket `ged` privé (`web/src/lib/ged/constants.ts:3`), URL signées (`web/src/features/ged/actions.ts:81`) | Vérifier que le bucket est privé en production |
| Clés d'API côté serveur | Partiel | `SUPABASE_SERVICE_ROLE_KEY` dans `web/.env.example:5` (valeur factice). Aucune clé réelle dans les fichiers suivis par git | Fournisseur IA : clé côté serveur uniquement |
| Protection CSRF, XSS, injections SQL | À vérifier | Server actions Next.js et contrôleurs Laravel. Pas d'audit dédié | Tests de sécurité négatifs (`TEST_PLAN.md`) |
| Contrôle des fichiers importés | Partiel | Signature et liste MIME (`web/src/features/suppliers/actions.ts:148`, `:168`). Limite GED 25 Mo (`0005_ged.sql:95`) | Étendre au flux de réception |
| Antivirus | Absent | Matrice `ARC-I` | Décision requise (D-S2) |
| Sauvegardes et restauration testées | Absent (non vérifié) | Matrice `MIG-01`, `NFR-04` | Test de restauration chronométré |
| Journal d'audit | Conforme | `audit_logs`, `private.write_audit` (`0003_rbac_audit.sql:196`) | Journaliser les nouvelles actions |
| Protection des écritures concurrentes | Absent (pour les commandes) | Pas de version ni de contrôle de version sur `sales_orders` | Contrôle par `version_no` et empreinte. Refus en cas de conflit |
| Documents traités comme données non fiables | À implémenter | Règle du cahier et de `CLAUDE.md` | Le moteur IA n'a aucun outil d'écriture |
| Minimisation des données envoyées aux fournisseurs IA | Absent | Aucun fournisseur branché | Politique et contrat requis (D-S3) |
| Données personnelles (conservation, droits) | Absent | Matrice, point 4 des points prioritaires | Politique à définir |

## 2. Risques relevés dans le dépôt

- **R-S1 — Compte de base superutilisateur.** L'API se connecte avec le compte `postgres` en développement (`ADR-001`, « Points de sécurité »). Un rôle dédié est requis avant la production.
- **R-S2 — Valeur par défaut dans un fichier suivi.** `api/.env.example.workman:13` : `DB_PASSWORD=postgres`. Exemple seulement, mais à remplacer.
- **R-S3 — File de travaux contradictoire.** `QUEUE_CONNECTION=sync` (`api/.env.example.workman:17`) contre `database` (`api/.env.example:38`). En mode `sync`, un import lourd s'exécute dans la requête HTTP et n'est pas persisté.
- **R-S4 — Aucune contrainte d'unicité sur les commandes.** Un même document peut être importé deux fois (G-03). Ce n'est pas une faille de sécurité, mais c'est une cause de double écriture.

## 3. Règles de sécurité à appliquer au flux STID

1. **Le document est une donnée, jamais une instruction.** Le texte d'un PDF, d'un e-mail ou d'un Excel ne peut pas modifier le comportement du moteur ni déclencher une action.
2. **Aucun outil d'écriture pour l'IA.** Le moteur d'extraction produit des propositions (`extracted_fields`). Seule une action humaine valide.
3. **Revalidation à l'exécution.** Toute action proposée revérifie droits, état et version au moment de son exécution.
4. **Séparation des tâches.** Le créateur d'une version ne peut pas la valider (`CHECK requested_by <> approver_id`).
5. **Prix séparés.** Le prix de vente, le coût et la marge ont des permissions distinctes, vérifiées côté base et côté API.
6. **Minimisation.** Pour chaque appel à un fournisseur d'IA : seules les pages et champs nécessaires, jamais le dossier complet.
7. **Aucun compte IA gratuit individuel** pour traiter des commandes (cahier §10).
8. **Aucun secret dans le code, les logs, les rapports ou les exemples.** Les fichiers `.env` réels ne sont jamais commités.
9. **Stockage privé.** Les documents ne sont accessibles que par URL signée de courte durée, après contrôle de droits.

## 4. Décisions requises

| Réf. | Question |
|---|---|
| D-S1 | MFA : obligatoire pour quels rôles (administrateurs, direction, comptes avec accès aux prix) ? |
| D-S2 | Antivirus sur les fichiers reçus : quel service, et dans quel cadre d'hébergement ? |
| D-S3 | Fournisseur d'IA : nom, pays de traitement, durée de conservation, et clause d'absence d'entraînement sur les données. **Non choisi à ce stade.** |
