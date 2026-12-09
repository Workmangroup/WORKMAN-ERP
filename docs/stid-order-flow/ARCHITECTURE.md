# ARCHITECTURE — STID ORDER FLOW AI

**Proposition de Phase 0.** Aucune décision n'est prise sans le propriétaire. Date : 9 décembre 2026.

## 1. Contraintes

- **Cahier §10** : PHP Laravel, Vue.js, MySQL, PhpSpreadsheet, API REST JSON, CRON ou n8n, stockage documentaire privé, GitHub, hébergement OVH mutualisé « sous réserve de compatibilité ».
- **Dépôt** : `docs/ADR-001-architecture-fullweb.md` (Laravel 12 en API seule, Next.js 15, Supabase Auth, PostgreSQL avec RLS) et `CLAUDE.md` (pas de Blade, pas d'application de bureau).
- **Principe du cahier §1** : « une commande, une validation, une source de données ». Base unique.

## 2. Décision D1 — pile et périmètre (à prendre par le propriétaire)

| Option | Description | Avantages | Inconvénients |
|---|---|---|---|
| **A — Module de WORKMAN ERP 360** (recommandé) | Nouveaux modules dans `api/` (Laravel 12) et `web/` (Next.js). Données dans la même base PostgreSQL avec RLS | Base unique. Réutilise clients, articles, tailles, GED, audit, droits. Respecte ADR-001 | Vue.js non utilisé. PostgreSQL n'est pas disponible sur l'hébergement mutualisé OVH (§4). Écran de validation en React |
| **B — Application séparée Laravel + Vue + MySQL** | Conforme au cahier mot pour mot | Hébergement mutualisé OVH natif (MySQL) | Second annuaire, second moteur de droits, double saisie des clients et articles. Contraire au but du projet. ADR-001 à réviser |
| **C — Hybride** | ERP unique (option A), et moteur d'extraction derrière une interface | Choix du moteur OCR et IA indépendant. Isole les données envoyées aux fournisseurs | Un service supplémentaire à héberger |

**Décision D1 — révisée (9 décembre 2026).** Le propriétaire a d'abord retenu l'option A, puis, après la confirmation que l'offre OVH inclut MySQL uniquement, il a choisi **S3 dans sa lecture (a) : STID ORDER FLOW AI en application séparée, hébergée sur OVH mutualisé. Backend Laravel 12 et MySQL, PHP 8.4. Frontend Next.js + React + Tailwind, comme WorkVoice : Vue.js du cahier est abandonné.** L'ERP WORKMAN 360 existant (Next.js, Supabase, PostgreSQL, RLS, ADR-001) n'est pas modifié. Détail : `ADR-STID-001-architecture.md`.

**Conséquences à acter par écrit avant la phase 1 :**

- Nouvelle décision d'architecture (ADR) pour l'application STID. ADR-001 n'est pas remplacé, car il concerne WORKMAN ERP 360.
- Double saisie des clients, articles et tailles entre l'ERP et l'application STID. Le principe du cahier « une commande, une source de données » n'est pas tenu. L'intégration entre les deux est à définir plus tard (API, phase 10 ou suivante).
- Deux moteurs de droits distincts (RLS côté ERP, règles côté application STID). Les règles de séparation des tâches et des prix devront être implémentées deux fois.
- Emplacement du code : nouveau dépôt ou dossier séparé, à décider. Ce dépôt n'est pas le bon endroit pour une application Laravel + Vue autonome.
- Hébergement : OVH mutualisé, PHP 8.4, MySQL inclus. Connexions sortantes et extensions à confirmer.

Le moteur d'extraction reste derrière une interface interchangeable.

*Ancienne décision (option A, PostgreSQL/Supabase) : remplacée.*

**Conséquences à traiter avant la phase 1 :**

- PostgreSQL n'est pas disponible sur l'hébergement mutualisé OVH (§4) : choisir l'hébergement de la base (`OPEN-09`).
- Vue.js n'est pas utilisé : le frontend est Next.js + React + Tailwind (décision S3). Écart avec le cahier §10 à acter dans l'ADR.
- MySQL est utilisé pour l'application STID (option S3). Ce point ne s'applique qu'à l'option A, abandonnée.
- ADR-001 reste la référence. Une note d'ajout pour STID ORDER FLOW AI est à rédiger.

## 3. Architecture logique (option A)

```
Boîte d'entrée (e-mail IMAP ou dépôt manuel)
  → Stockage privé + empreinte SHA-256 + version (GED existante)
  → Identification du client (règles + liste des clients)
  → Connecteurs d'extraction : texte natif | OCR | IA (interchangeables)
  → Normalisation (unités, dates, devises, tailles). Valeurs brutes conservées
  → Contrôles RG01 à RG20
  → Validation humaine (écran côte à côte)
  → Enregistrement de la version validée : commande, lignes, quantités par taille (transaction)
  → Tâches de synchronisation Excel (mapping versionné, sauvegarde, contrôle de concurrence)
  → Planning commercial, planning production, exports
```

**Règles d'architecture :**

- Aucune commande validée n'est écrite sans validation humaine. Les étapes intermédiaires n'écrivent que des **états** (`extraction_jobs`, `extracted_fields`).
- Chaque étape est **idempotente**. Une relance ne crée pas de doublon (clés d'idempotence dans `DATA_MODEL.md`).
- Chaque étape est **persistée** : une panne reprend à l'état enregistré.

## 4a. Analyse OVH mutualisé — 9 décembre 2026 (demande du propriétaire)

Objectif : faire tourner la plateforme sur l'hébergement web mutualisé OVH. Conséquence directe : la pile décidée en D1 (option A) doit être reconsidérée par composant.

**Statut des sources.** Les pages `docs.ovhcloud.com` n'ont pas pu être ouvertes depuis cette session (échec de résolution DNS). Seuls des extraits de moteur de recherche sont disponibles. Tout ce qui suit est donc **à confirmer** sur la documentation complète ou sur l'offre achetée.

| Composant | Exigence du dépôt | Ce que l'hébergement mutualisé permet (selon extraits) | Verdict |
|---|---|---|---|
| API Laravel 12 | PHP ≥ 8.2 (`api/composer.json`) | **PHP 8.4 disponible sur l'offre (confirmé par le propriétaire, 9 décembre 2026)** | **Compatible** (8.4 ≥ 8.2). Vérifier les extensions requises (`pdo_pgsql`, `zip`, etc.) |
| Frontend Next.js 15 | Serveur Node.js pour le rendu serveur (server actions) | Pas de Node.js en production sur mutualisé (cahier §10 l'interdit aussi) | **Incompatible** en l'état. Option : export statique (SPA) servi par OVH, avec toute la logique côté API |
| PostgreSQL + RLS (Supabase) | Base hébergée, auth Supabase | Pas de PostgreSQL inclus dans l'hébergement mutualisé. Un service de base OVH séparé existe (« Web Cloud Databases », lié aux hébergements web) : **types et versions non confirmés** | **Incompatible** avec l'hébergement seul. Option : base externe |
| Authentification Supabase | Jetons émis par Supabase | Dépend du fournisseur Supabase, pas de l'hébergement | **Hors OVH** dans tous les scénarios sauf réécriture |
| Tâches planifiées | CRON persistant | Tâches CRON disponibles. Limite : une tâche dépassant 3 600 s est interrompue (extrait) | **Compatible** sous réserve de lots courts |
| Mémoire, temps d'exécution | — | 128 Mo sans PHP-FPM, 512 Mo avec ; 120 s / 165 s (extrait) | **Contraignant** pour l'OCR et l'IA : à déporter |
| php.ini | Réglages d'upload, mémoire | Non modifiable (extrait) | **Contraignant** : limites d'envoi à vérifier |
| MySQL | Cahier §10 | **Base incluse à l'offre : MySQL (confirmé par le propriétaire, 9 décembre 2026).** Version non modifiable (extrait) | **Possible**, mais PostgreSQL/Supabase ne tourne pas sur cette base : la RLS, les fonctions `private.*` et l'auth Supabase ne sont pas portables sans réécriture (voir S3) |

**Trois scénarios possibles, à trancher par le propriétaire :**

- **S1 — Hybride (recommandé sous contrainte OVH).** API Laravel sur OVH mutualisé ; frontend Next.js exporté en statique et servi par OVH ; base PostgreSQL et auth Supabase conservées hors OVH (Supabase hébergé ou VPS). Garde la RLS et les 31 migrations testées. Exige une connexion sortante depuis OVH vers la base et Supabase : **à vérifier** (extrait non confirmé).
- **S2 — Tout sur OVH avec base OVH.** Laravel + statique sur mutualisé ; PostgreSQL via « Web Cloud Databases » si la version et l'accès sont confirmés. Auth : Supabase reste externe, ou réécriture de l'authentification en Laravel. Les politiques RLS et fonctions `private.*` doivent alors être portées ou remplacées côté API : **travail majeur**.
- **S3 — Pile retenue sur OVH (Laravel 12 + MySQL en backend, Next.js + React + Tailwind en frontend).** Vue.js du cahier abandonné. Conforme au cahier. Réécriture des règles de sécurité SQL (RLS, `private.has_perm`) et des 31 migrations : **perte de l'existant testé**, contraire à ADR-001 et au principe « ne pas réécrire ».

**Recommandation : S1.** Elle ne réécrit rien, respecte ADR-001 et garde l'isolation en base. Elle dépend de deux vérifications OVH : la version de PHP et la connexion sortante vers la base.

**Vérifications à obtenir pour trancher :**

1. Accès à `docs.ovhcloud.com` depuis la session, ou copie de la page « Spécificités techniques » et de la page « Versions disponibles des langages » de l'offre achetée.
2. Liste des versions PHP, et lequel est utilisé par défaut.
3. Autorisation de connexions sortantes (port PostgreSQL 5432 et HTTPS) depuis l'hébergement.
4. Types de base proposés sur l'offre (MySQL seul, ou aussi PostgreSQL via Web Cloud Databases) et leur version.
5. Limites d'envoi de fichier et espace disque de l'offre.

## 4. Hébergement OVH — vérification partielle

Recherche effectuée le 9 décembre 2026. Les constats ci-dessous viennent d'**extraits** de documentation, pas d'une lecture complète. Ils doivent être confirmés sur l'offre réellement achetée.

- Spécificités techniques des hébergements web : https://docs.ovhcloud.com/fr/guides/web-cloud/web-hosting/hosting-technical-specificities
- Tâches planifiées (CRON) : https://docs.ovhcloud.com/fr/guides/web-cloud/web-hosting/cron-tasks

**Constats :**

- **Version MySQL** : non modifiable pour la base incluse à l'hébergement.
- **PostgreSQL** : aucune information trouvée. L'option A exige donc un hébergement PostgreSQL séparé (Supabase hébergé, ou VPS). Cela pose la question d'hébergement déjà ouverte dans la matrice (`ARC-J`).
- **Mémoire PHP** : 128 Mo sans PHP-FPM, 512 Mo avec PHP-FPM. Temps d'exécution : 120 s, passé à 165 s avec PHP-FPM. Valeurs tirées d'un extrait, à vérifier.
- **CRON** : une tâche dépassant 3 600 s est interrompue.
- **php.ini** : non modifiable. La configuration PHP est commune à l'infrastructure.

**Conséquences de conception :**

- Traitements par lots courts, avec reprise sur l'état persisté.
- Pas de Redis, pas de worker permanent (cahier §10).
- L'OCR et l'IA lourds ne doivent **pas** tourner dans le PHP mutualisé. Ils passent par un service externe autorisé, appelé depuis une tâche persistée.

**À vérifier avant la phase 1 :**

1. Versions de PHP réellement disponibles et extensions : PhpSpreadsheet, `pdo_pgsql` ou `pdo_mysql`, `zip`, `gd` ou `imagick`.
2. Taille maximale d'envoi de fichier et espace disque.
3. Accès SSH et tâches CRON disponibles sur l'offre.
4. Liste à jour des versions par offre : `webhosting-infos.hosting.ovh.net`.

## 5. Composants

| Composant | Choix | Statut |
|---|---|---|
| Backend API | Laravel 12 | Déjà présent. Conforme au cahier |
| Frontend | Next.js 15 (existant) ou Next.js + React + Tailwind pour STID (Vue.js du cahier abandonné) | **D1** |
| Base de données | PostgreSQL via Supabase (existant) ou MySQL (cahier) | **D1**. Conserver la RLS si PostgreSQL |
| Excel | PhpSpreadsheet (cahier) | Compatible avec Laravel. **Test de fidélité obligatoire** (formules, mises en page, validations). Les macros `.xlsm` et certains objets (segments, graphiques, tableaux croisés) peuvent ne pas être préservés. À vérifier sur copies |
| Extraction PDF texte | Parseur à choisir | Non choisi. À tester sur les PDF de référence (non reçus) |
| OCR | Moteur interchangeable | Non choisi |
| IA | Fournisseur à choisir | Non choisi. Contrat, politique de conservation et minimisation requis (§7) |
| E-mail | IMAP (cahier) | Non implémenté |
| Tâches | Table `jobs` persistée, appelée par CRON | La migration `api/database/migrations/0001_01_01_000002_create_jobs_table.php` existe. Driver `database` dans `api/.env.example:38`, `sync` dans `api/.env.example.workman:17` (G-10). À valider sur OVH |
| Stockage | Bucket privé, URL signées | Existant (`ged`). Accès public interdit |
| Journal | `audit_logs` | Existant |

## 6. Contrat d'extraction (par champ)

Chaque champ extrait conserve :

- valeur brute, valeur normalisée ;
- version du document source, page, zone (jsonb, facultative) ;
- indicateur de confiance ;
- statut : `propose`, `valide`, `corrige`, `absent`, `incertain` ;
- historique des corrections (append-only).

**Règle de base :** une information absente est enregistrée **NULL**. Aucune valeur n'est inventée, et aucun prix absent n'est remplacé par zéro (cahier §7).

**Bandes de confiance** (cahier §4, indicatives, à calibrer sur les tests réels) : 95–100 % préremplissage ; 80–94 % contrôle métier ; 50–79 % vérification recommandée ; < 50 % saisie manuelle. Aucun score ne garantit l'exactitude.

## 7. Sécurité d'architecture

- Les documents, PDF, pièces jointes et e-mails sont des **données non fiables**. Leur contenu n'est jamais exécuté comme instruction (`CLAUDE.md`, cahier §4).
- Le moteur d'IA n'a **aucun outil d'écriture**. Toute action proposée revalide les droits, l'état et la version au moment de l'exécution.
- **Minimisation** : seuls les pages et champs nécessaires sont envoyés au fournisseur. Pas de compte IA gratuit individuel (cahier §10).
- Clés d'API uniquement côté serveur. Aucune clé dans le navigateur.

## 8. Ce qui n'est pas décidé

- D1 : option d'architecture.
- Fournisseur d'extraction, d'OCR et d'IA, et conditions de confidentialité.
- Hébergement de PostgreSQL pour l'option A.
- Mode d'échange des fichiers Excel (voir `EXCEL_MAPPING.md`, D-E1).
