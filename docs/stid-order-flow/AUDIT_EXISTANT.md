# AUDIT_EXISTANT — STID ORDER FLOW AI

**Phase 0 — livrable partiel.** Date : 9 décembre 2026. Statut : brouillon à valider.

## 1. Périmètre et méthode

- **Référence** : `STID_ORDER_FLOW_AI_Cahier_des_charges_V1.0.docx` (version 1.0, 9 décembre 2026). Le document a été lu intégralement.
- **Dépôt analysé** : `/home/user/WORKMAN-ERP`, branche `claude/practical-faraday-2aj6c4`, commit `19125e5`. L'arbre de travail était propre avant ce lot.
- **Méthode** : analyse statique des migrations `supabase/migrations/0001` à `0031`, des routes et contrôleurs de `api/`, des modules de `web/src/features/` et de `docs/`.

**Non réalisé dans cette phase, et pourquoi :**

- **Base vivante non interrogée.** Docker est indisponible dans la session. Les constats portent sur les fichiers de migration, pas sur la base locale `supabase_db_mb-confection-erp`.
- **Tests non exécutés.** `web/node_modules` et `api/vendor` sont absents, et Docker est indisponible.
- **Fichiers PDF et Excel non analysés.** Les 3 PDF (CLINOTEST 34997, ÉCHOPPE 41712, KM CONCEPT A2600865) et les 6 Excel du cahier (§2) ne sont pas présents dans l'environnement. Seul le fichier `.docx` a été reçu. Aucune feuille, cellule, formule ni fusion n'a été lue, et aucune donnée n'est déduite de ces fichiers. Voir `EXCEL_MAPPING.md`.

## 2. Synthèse

- Le dépôt est l'ERP **WORKMAN ERP 360** (Laravel 12 API, Next.js 15, Supabase Auth, PostgreSQL avec RLS). Ce n'est pas une application séparée.
- Il contient déjà des briques utiles au cahier : sociétés et RLS, clients, articles versionnés, tailles, couleurs et variantes sous forme d'enregistrements, GED versionnée avec empreinte SHA-256, journal d'audit, devises, commandes clients, ordres de fabrication, sous-traitance et expéditions.
- Il ne contient **aucune brique d'ingestion documentaire** : pas d'extraction PDF, d'OCR ou d'IA, pas de boîte de réception, pas de mapping Excel, pas de version de commande, pas de détection de doublons de commande.
- **Une seule société existe en base** (`MB Confection`). STID EXPORT n'est pas créée (`docs/erp360/PROJECT_STATE.md` §2.2, point OPEN-01).

## 3. Capacités existantes réutilisables

| # | Capacité | Preuve (fichier:ligne) | Usage pour STID | État |
|---|---|---|---|---|
| 1 | Sociétés, isolation | `supabase/migrations/0001_auth_core.sql:16` (`companies`), `:102` (`private.current_company`), `:107` (`private.has_perm`) ; 120 occurrences de `enable row level security` sur 0001–0031 | Base de toutes les tables STID | Réutilisable. Isolation multi-société **non testée** (une seule société) |
| 2 | Clients | `0004_clients.sql:70` : devise, langue, Incoterm, conditions de paiement, tolérance de livraison, archivage ; API `api/routes/api.php` | M05 | Réutilisable. Manquent paramètres d'extraction, modèles documentaires, workflow |
| 3 | Articles versionnés | `0007_articles.sql` : `internal_ref`, `client_ref`, index unique `(client_id, lower(btrim(client_ref)))` à la ligne 77 ; `article_versions` (statuts `draft/validated/obsolete`, `spec jsonb`) | M07 | Réutilisable. La référence client unique par client (BR-CLI-003) existe |
| 4 | Tailles, couleurs, variantes | `0015_variants.sql:52` (`sizes`), `:81` (`product_variants` : SKU, prix, devise, BOM), `variant_stock` | M09, M10 | Structure en enregistrements, conforme au §8 du cahier. Grilles, bi-tailles et longueurs **absentes** (G-04 à G-06) |
| 5 | Commandes clientes | `0010_mrp.sql:34` (`sales_orders` : `client_ref`, statut, client), `:51` (`sales_order_lines` : article, `qty`, `due_date`) | M10 | Réutilisable. Pas de version, pas de variante, pas d'unicité (G-02, G-03, G-04) |
| 6 | GED et originaux | `0005_ged.sql:85` (`ged_document_versions` : `version_no`, `sha256`, `storage_bucket` privé, 25 Mo) ; URL signée d'envoi `web/src/features/ged/actions.ts:81` ; bucket `ged` (`web/src/lib/ged/constants.ts:3`) | M03 (stockage), M24, conservation des originaux (règle 11) | Base réutilisable. Pas d'extraction |
| 7 | Contrôle des fichiers | `web/src/features/suppliers/actions.ts:148` (signature de fichier), `:168` (liste MIME) | M03 | Réutilisable et à étendre au nouveau flux |
| 8 | Journal d'audit | `0003_rbac_audit.sql:196` (`private.write_audit`), table `audit_logs` | M31 | Réutilisable |
| 9 | Numérotation | `company_sequences`, `private.next_seq` (`PROJECT_STATE.md` §2.4) | Codes de commande | Réutilisable |
| 10 | Devises et TVA export | `0027_multicurrency.sql` (`currencies`), `0029_export_vat_rule.sql`, `0030_vat_rates_versioned.sql` | RG06, RG07 | Réutilisable. Les taux ne doivent pas être figés dans le code |
| 11 | Ordres de fabrication, ateliers | `0019_production.sql` (`production_orders`, `work_centers`), `0016_subcontracting.sql` (`subcontractors`, `subcontract_orders`) | M14, M17, M18 | Partiel |
| 12 | Expéditions | `0021_shipping.sql` (`shipments`, `shipment_lines`) | M23 | Partiel. Pas de reliquats (RG18) |
| 13 | MRP, stock, achats | `0009_stock.sql`, `0010_mrp.sql` (`mrp_forecasts`), `0011_purchases.sql` | M16, M19 | Partiel |
| 14 | Copilote | `0024_copilot.sql` (`copilot_conversations`, `copilot_messages`) | M26 | Stockage seulement. **Aucun fournisseur d'IA branché** (aucun appel de modèle dans `web/src` ni `api/app`) |
| 15 | Export tableaux | `web/src/lib/data/table-utils.ts:85-97` (classeur SpreadsheetML XML 2003) ; CSV à séparateur « ; » (`:72`) | Exports | Ne préserve aucun modèle Excel existant. Pas de mapping |
| 16 | API REST | `api/routes/api.php` : `/api/v1/clients*`, `/payment-terms`, `/sales-reps`, `/users/directory`, `/health` ; contrôleurs dans `api/app/Http/Controllers/Api/V1/` | M28 | Seul le module clients est exposé. OpenAPI rédigé à la main (`docs/api/openapi.yaml`) |

## 4. Écarts constatés par rapport au cahier

| Réf. | Constat | Preuve | Conséquence |
|---|---|---|---|
| G-01 | Aucune table de documents entrants, d'extraction, de champ extrait ou de correction | Liste complète des tables des migrations 0001–0031 | M02, M03, M04, M11, M32 à créer |
| G-02 | `sales_orders` n'a ni version ni empreinte de document | `0010_mrp.sql:34` | M21 à créer |
| G-03 | Aucune contrainte d'unicité sur `(company_id, client_id, client_ref)`. Seul un index non unique `sales_orders_idx` existe | `0010_mrp.sql:49` | Doublons de commande possibles (RG08) |
| G-04 | Une ligne de commande pointe vers un **article**, pas vers une variante, et ne porte pas de quantité par taille | `0010_mrp.sql:51-58` | Impossible de stocker « 650 pièces réparties sur 3 longueurs » ou « 8 tailles » (RG05) |
| G-05 | `sizes.size_group` n'accepte que `letters`, `numeric`, `other` | `0015_variants.sql:57` | Bi-tailles, longueurs courte/normale/longue, tailles enfant et uniques non modélisées (§7 du cahier) |
| G-06 | Pas d'axe « longueur » ni de grille de tailles rattachée à un article | `0015_variants.sql` | CLINOTEST (3 longueurs) non modélisable en l'état |
| G-07 | Aucun moteur de mapping Excel. Seul un export SpreadsheetML existe | `web/src/lib/data/table-utils.ts:85` | M12 à créer depuis zéro |
| G-08 | Aucun connecteur e-mail, OCR ou IA | Recherche `ocr`, `imap`, `openai`, `anthropic`, `llm` dans `web/src`, `api/app` : aucun résultat applicatif | M02, M04 à créer |
| G-09 | Une seule société. STID EXPORT absente | `PROJECT_STATE.md` §2.2 | Tests d'isolation impossibles sans le lot L1 |
| G-10 | Configuration de file contradictoire : `QUEUE_CONNECTION=sync` dans `api/.env.example.workman:17`, `QUEUE_CONNECTION=database` dans `api/.env.example:38` | Deux fichiers | Imports asynchrones (§10 : tâches persistées) à cadrer |
| G-11 | Pas de MFA (SEC-01), pas d'antivirus (ARC-I) | `docs/MATRICE_ECARTS_CDC.md` | Exigences du cahier §10 non couvertes |
| G-12 | Sauvegarde et restauration non vérifiées (MIG-01) | `docs/MATRICE_ECARTS_CDC.md` | Exigence de restauration (§11) non couverte |
| G-13 | Aucune permission dédiée au **prix de vente**. Les codes existent pour les coûts (`costs.read`) et les commandes (`orders.read`, `orders.write`, `orders.confirm`) | Codes de permission dans les migrations (`grep` sur `'*.read'`, `'*.write'`) | Règle « accès aux prix distinct » (cahier §9, CLAUDE.md) à implémenter. La lecture du prix via `variants.read` reste à vérifier |

## 5. Anomalies du dépôt

Aucune correction n'a été faite. Chaque point attend une décision.

- **A-01 — Pile technique.** Le cahier demande Vue.js et MySQL. Le dépôt utilise Next.js 15 et PostgreSQL/Supabase (`docs/ADR-001-architecture-fullweb.md`, matrice `ARC-A` et `ARC-C`). Décision D1 dans `ARCHITECTURE.md`.
- **A-02 — Rattachement du cahier.** Le cahier STID ORDER FLOW AI n'est mentionné ni dans `CLAUDE.md`, ni dans `docs/`, ni dans `PROJECT_STATE.md`. Il faut décider s'il est un lot de l'ERP ou un projet séparé.
- **A-03 — Document de déploiement obsolète.** `deploy/mbconfecdperp/LISEZMOI.txt` annonce « 27 migrations » et « 125 tables ». Le dépôt contient 31 migrations. Ce fichier n'a pas été modifié.
- **A-04 — Duplication.** `deploy/mbconfecdperp_ftp.zip` et `deploy/mbconfecdperp/` dupliquent le SQL de déploiement. Ce sont des copies à risque de dérive. Ne pas les utiliser comme source.
- **A-05 — Valeur de développement dans un fichier suivi.** `api/.env.example.workman:13` contient `DB_PASSWORD=postgres`. Une recherche de motifs de clés (JWT, `sk-…`, secrets non vides) sur les fichiers suivis par git n'a rien trouvé. `api/.gitignore` et `web/.gitignore` ignorent `.env`.
- **A-06 — Tailles de départ.** `0015_variants.sql:138-141` insère XS à 4XL et les pointures 36 à 60 (pas). Ce sont des données de démarrage et non une structure. À traiter comme paramétrage.
- **A-07 — Nom de fichier à confirmer (cahier).** « CLINOTESTONGOINIG ORDRES 2026 » : graphie à confirmer. « ONGOING » est probable, mais ce n'est pas vérifié. Ne pas corriger sans le fichier.
- **A-08 — Numéros voisins (cahier).** Le PDF CLINOTEST porte le numéro 34997 et l'Excel « ORDRE 34899 ». Risque de confusion : à confirmer sur les sources.
- **A-09 — Tests de la partie API.** `api/tests/Feature/ExampleTest.php` et `api/tests/Unit/ExampleTest.php` sont les exemples par défaut de Laravel. Le seul test API réel est `api/tests/smoke/clients.sh`.

## 6. Constat module par module (cahier §3)

Décompte : **3 présents** (M24, M29, M31), **18 partiels**, **11 absents**. État d'après les migrations, à confirmer en base vivante.

| Module | État | Référence | Écart principal |
|---|---|---|---|
| M01 Dashboard | Partiel | `0023_executive.sql`, `command-center` | Pas d'alertes d'ingestion |
| M02 Smart Order Inbox | Absent | — | À créer |
| M03 Import universel | Absent (GED seule) | `0005_ged.sql` | Parseurs à créer |
| M04 Extraction hybride | Absent | — | À créer |
| M05 Gestion clients | Partiel (solide) | `0004_clients.sql` | Paramètres d'extraction, modèles, workflow |
| M06 Modèles documentaires | Absent | — | À créer |
| M07 Référentiel articles | Partiel | `0007_articles.sql`, `0013_pdm.sql` | Patronage, tissus, composition, grammage, conditionnement à vérifier |
| M08 Matières | Partiel | `bom_materials` (`0008_bom.sql`), `suppliers` (`0006`) | Fournitures et étiquettes à confirmer |
| M09 Tailles et variantes | Partiel | `0015_variants.sql` | Grilles, bi-tailles, longueurs (G-04 à G-06) |
| M10 Commandes | Partiel | `0010_mrp.sql` | Variante, version, unicité (G-02 à G-04) |
| M11 Validation | Absent | Motif de validation GED et articles réutilisable (`0005`, `0007`) | Écran côte à côte |
| M12 Excel Mapping Builder | Absent | — | À créer (G-07) |
| M13 Bons internes | Absent | `production_orders` existe | Modèle STID à créer |
| M14 PV de coupe | Absent | — | À créer |
| M15 État global | Partiel | `0023_executive.sql` | État multiclients des commandes à créer |
| M16 Planning commercial | Partiel | `mrp_forecasts` (`0010`) | — |
| M17 Planning production | Partiel | `0019_production.sql` | Charge et délais |
| M18 Ateliers et façonniers | Partiel | `0016_subcontracting.sql` | — |
| M19 Manquants | Partiel | `mrp_run_*`, `stock_reservations` | — |
| M20 Ongoing Orders | Partiel | Vue client 360 (`client360.service.ts`) | Pas de suivi de commandes en cours |
| M21 Versionnage | Absent | Motif présent : `article_versions`, `bom_versions` | À créer (G-02) |
| M22 Anomalies et doublons | Absent | — | À créer (G-03) |
| M23 Export et livraison | Partiel | `0021_shipping.sql` | Reliquats (RG18) |
| M24 GED | Présent | `0005_ged.sql` | Pas de lien avec les commandes entrantes |
| M25 Reporting | Partiel | `0023_executive.sql` | — |
| M26 Assistant IA | Partiel (stockage seul) | `0024_copilot.sql` | Aucun fournisseur d'IA |
| M27 Portail client | Partiel | `profiles.user_type = 'client'` (`0001`) | À tester (RLS) |
| M28 Intégration ERP | Partiel | `api/` | Une seule ressource exposée |
| M29 Utilisateurs, permissions | Présent | `0001`, `0002`, `0003` | Permission prix de vente (G-13) |
| M30 Administration | Partiel | — | — |
| M31 Audit | Présent | `0003_rbac_audit.sql` | — |
| M32 Apprentissage supervisé | Absent | — | À créer, après M11 |

## 7. Points à valider

1. Fournir les **3 PDF** et les **6 Excel** (voir `EXCEL_MAPPING.md`). Sans eux, la phase 0 n'est pas complète.
2. Faire un état des lieux SQL sur la base vivante quand Docker sera disponible. Il confirmera les tables et colonnes décrites ici.
3. Trancher D1 (architecture) dans `ARCHITECTURE.md`.
