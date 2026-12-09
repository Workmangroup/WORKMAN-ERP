# ADR-STID-001 — Architecture de STID ORDER FLOW AI

**Statut :** accepté par le propriétaire, 9 décembre 2026.
**Portée :** application STID ORDER FLOW AI uniquement. Ne modifie pas ADR-001 (WORKMAN ERP 360).

## Contexte

- Le cahier des charges v1.0 impose Laravel, Vue.js, MySQL, PhpSpreadsheet, API REST JSON et hébergement OVH mutualisé.
- L'hébergement mutualisé OVH inclut **MySQL uniquement** (confirmé par le propriétaire). PostgreSQL et Supabase ne sont pas disponibles sur cette offre.
- **PHP 8.4** est disponible sur l'offre (confirmé par le propriétaire).
- L'ERP WORKMAN 360 existant utilise Next.js, Supabase et PostgreSQL avec RLS (ADR-001). Il n'est pas modifié.
- Un projet frère, **WorkVoice**, utilise une API PHP REST et Next.js + React + Tailwind (`docs/API_STANDARDS.md`, `docs/UI_UX_GUIDELINES.md`).

## Décision

1. **Backend** : Laravel 12, API REST JSON, PHP 8.4, base **MySQL** (offre OVH).
2. **Frontend** : **Next.js + React + Tailwind**, convention de WorkVoice. **Vue.js du cahier est abandonné.**
3. **Hébergement** : OVH mutualisé, sous réserve des points de vérification ci-dessous.
4. **Emplacement du code** : dossier `stid-order-flow/` à la racine de ce dépôt, séparé de `api/` et `web/` (ERP).
5. **Documents** : pièces, PDF et Excel originaux conservés en stockage privé avec empreinte SHA-256, versions conservées.
6. **Moteur d'extraction** : derrière une interface interchangeable (texte natif, OCR, IA).
7. **Tâches longues** : persistées en base, exécutées par CRON, reprise sur erreur. Pas de worker permanent, pas de Redis.

## Options écartées

| Option | Raison du rejet |
|---|---|
| Pile du cahier avec Vue.js | Remplacée par la convention WorkVoice, choix du propriétaire |
| Option A (module de l'ERP, PostgreSQL/Supabase) | PostgreSQL et Supabase ne sont pas inclus dans l'offre OVH |
| Réécriture de l'ERP en MySQL | Hors périmètre ; ADR-001 reste en vigueur |

## Conséquences

- **Double saisie** : clients, articles et tailles sont saisis dans l'ERP et dans l'application STID. Le principe du cahier « une commande, une source de données » n'est pas tenu. L'intégration sera définie plus tard (API).
- **Deux moteurs de droits** : la RLS de l'ERP et les règles de l'application STID devront appliquer la séparation des tâches et des prix séparément.
- **Next.js en production sur OVH mutualisé** : Next.js avec rendu serveur a besoin d'un environnement Node.js, que le mutualisé ne fournit pas (cahier §10). Il faut donc soit un export statique (sans rendu serveur), soit un hébergement Node séparé. **Point à trancher** avant la phase 1.
- **Pas de Redis, pas de worker permanent** : les traitements longs passent par des tâches persistées et CRON (limite de 3 600 s par tâche, extrait OVH à confirmer).

## Points à vérifier avant la phase 1

1. Extensions PHP disponibles sur l'offre (`zip`, `gd` ou `imagick` pour les PDF, `intl`).
2. Connexions sortantes vers un éventuel service OCR ou IA.
3. Limites d'envoi de fichier et espace disque.
4. Mode de rendu Next.js compatible avec l'hébergement (export statique ou Node séparé).
5. Confirmation du fonctionnement de WorkVoice sur le même hébergement, si disponible.

## Références

- Cahier des charges STID ORDER FLOW AI v1.0, §10.
- `docs/ADR-001-architecture-fullweb.md` (ERP, inchangé).
- `docs/stid-order-flow/ARCHITECTURE.md`, sections 2 et 4a.
