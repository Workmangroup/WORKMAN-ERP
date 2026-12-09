# DATA_MODEL — STID ORDER FLOW AI

**Proposition. Aucune migration n'est créée.** Date : 9 décembre 2026.

## 1. Principes

- **Société obligatoire** : `company_id` sur chaque table, avec RLS. Le dépôt suit déjà ce principe.
- **Tailles et axes = enregistrements**, jamais des colonnes figées (cahier §8). Le dépôt a déjà `sizes` en enregistrements, mais il n'accepte que trois groupes (G-05).
- **Versions immuables** : une version validée ne se modifie pas. Une correction crée une nouvelle version.
- **Absence = NULL**. Aucun zéro par défaut pour un prix ou une quantité.
- **Migrations additives** : pas de `DROP`, pas de `TRUNCATE`, versionnées (`CLAUDE.md`).
- **Séparation des droits** : prix de vente, coût, marge, export et approbation ont des permissions distinctes.

## 2. Correspondance cahier §8 → dépôt

| Domaine | Table du cahier | Existant | Action |
|---|---|---|---|
| Organisation | `companies`, `users`, `roles`, `permissions` | `companies`, `profiles`, `roles`, `permissions`, `role_permissions`, `user_roles` (`0001`, `0002`) | **Réutiliser** |
| Clients | `clients`, `client_contacts`, `client_settings` | `clients`, `client_contacts`, `client_addresses` (`0004`) | Réutiliser. **Nouveau** : `client_settings` (paramètres d'extraction et de mapping, versionnés) |
| Documents | `documents`, `document_versions`, `document_templates` | `ged_documents`, `ged_document_versions` (`0005`) | Réutiliser. **Ajouter** : canal de réception, expéditeur, date de réception. **Nouveau** : `document_templates` |
| Commandes | `orders`, `order_versions`, `order_lines` | `sales_orders`, `sales_order_lines` (`0010`) | Étendre `sales_orders` (version courante, document source, empreinte). **Nouveau** : `order_versions`, `order_lines` (§3) |
| Variantes | `order_line_variants`, `sizes`, `size_grids`, `colors` | `sizes`, `colors`, `product_variants` (`0015`) | Étendre `sizes` (G-05). **Nouveau** : `size_grids`, `size_grid_items`, `order_line_quantities` |
| Articles | `products`, `client_products`, `product_versions` | `product_master` (`0013`), `articles`, `article_versions` (`0007`) | Réutiliser |
| Technique | `fabrics`, `suppliers`, `trims`, `product_bom` | `suppliers` (`0006`), `bom_materials`, `boms` (`0008`) | Réutiliser. Tissus et fournitures à confirmer |
| IA | `extraction_jobs`, `extracted_fields`, `extraction_corrections` | — | **Nouveau** |
| Excel | `excel_templates`, `excel_mappings`, `mapping_fields` | — | **Nouveau** |
| Synchronisation | `sync_jobs`, `sync_logs`, `file_versions` | — | **Nouveau**. `file_versions` peut s'appuyer sur la GED |
| Validation | `validation_workflows`, `approval_requests` | Motif de validation dans la GED et les articles | **Nouveau** (§4) |
| Production | `production_orders`, `production_planning`, `workshops` | `production_orders`, `work_centers`, `subcontractors` | Rapprocher. Pas de doublon |
| Livraison | `shipments`, `shipment_lines` | `shipments`, `shipment_lines` (`0021`) | Réutiliser. Ajouter reliquats |
| Contrôle | `anomalies`, `notifications`, `audit_logs` | `audit_logs` (`0003`) | Réutiliser l'audit. **Nouveau** : `anomalies`, `notifications` |

## 3. Tables nouvelles proposées (colonnes clés)

### 3.1 Versions de commande

**`order_versions`** : `id`, `company_id`, `order_id`, `version_no` (≥ 1), `status` (`draft`, `to_validate`, `validated`, `superseded`, `cancelled`), `source_document_version_id` (→ `ged_document_versions`), `fingerprint_sha256`, `client_order_ref`, `currency` (→ `currencies`), `created_by`, `validated_by`, `validated_at`, `decision_comment`.
- Contrainte : `UNIQUE (order_id, version_no)`.
- Une version `validated` ne peut plus être modifiée : garde en base (trigger).

**`order_lines`** : `id`, `company_id`, `order_version_id`, `line_no`, `line_key` (stable, cahier §6), `article_id` (nullable tant que non identifié), `client_article_ref_raw`, `description_raw`, `colour_id` (nullable), `unit_price` (nullable), `qty_total` (nullable), `requested_date` (nullable), `confirmed_date` (nullable), `source_raw` (jsonb des valeurs brutes), `status`.
- `unit_price` : précision à décider (D-M1).

**`order_line_quantities`** : `id`, `company_id`, `order_line_id`, `size_id` (→ `sizes`), `length_code` (nullable), `qty` (nullable, ≥ 0).
- Contrainte RG05 : la somme des `qty` égale `order_lines.qty_total` lorsque les deux sont renseignés. À implémenter en trigger.

### 3.2 Grilles de tailles

- **`sizes`** : étendre `size_group` au-delà de `letters`, `numeric`, `other` (G-05). Les groupes ne doivent pas être codés en dur : créer une table `size_kinds` (code, libellé, paramétrable par société).
- **`size_grids`** : `id`, `company_id`, `client_id` (nullable), `name`, `kind`, `status` (`draft`, `validated`, `obsolete`).
- **`size_grid_items`** : `grid_id`, `size_id`, `axis` (`main` ou `length`), `sort_order`.
- **Bi-tailles** (cas KM CONCEPT) : à modéliser avec deux dimensions. **Décision requise** (D-M2) : format de la pointure double, et ordre des dimensions.

### 3.3 Extraction

**`extraction_jobs`** : `id`, `company_id`, `document_version_id`, `engine`, `template_version`, `status` (`queued`, `running`, `done`, `failed`, `retry`), `attempts`, `next_run_at`, `error_code`, `error_message` (nettoyé, sans donnée sensible), `started_at`, `finished_at`.
- Clé d'idempotence : `UNIQUE (company_id, document_version_id, engine, template_version)`.

**`extracted_fields`** : `id`, `company_id`, `extraction_job_id`, `document_version_id`, `target_path` (par exemple `order.client_ref` ou `line[3].qty_total`), `raw_value` (text, nullable), `normalized_value` (jsonb, nullable), `page` (int, nullable), `zone` (jsonb, nullable), `confidence` (numeric(4,3), nullable), `validation_status`, `corrected_value`.
- Champ absent : `raw_value = NULL` et `validation_status = 'absent'`.

**`extraction_corrections`** : `id`, `field_id`, `old_value`, `new_value`, `user_id`, `reason`, `created_at`. **Append-only**.

### 3.4 Mapping Excel

**`excel_templates`** : `id`, `company_id`, `client_id` (nullable), `name`, `file_sha256`, `document_version_id`, `sheet_name`, `header_row`, `start_row`, `status`.

**`excel_mappings`** : `id`, `company_id`, `template_id`, `version_no`, `status` (`draft`, `tested`, `validated`, `superseded`), `mode` (`new_file`, `append`, `update`, `partial_sync`, `full_export`, `simulation`), `key_definition` (jsonb), `protected_columns` (jsonb), `created_by`, `validated_by`.

**`mapping_fields`** : `id`, `mapping_id`, `target_path`, `source_kind` (`cell`, `column`, `named_range`, `computed`), `source_ref` (par exemple `B12` ou `C`), `transform` (jsonb : `copy`, `sum`, `group`, `concat`, `lookup`, `condition`, `pivot`), `position`.

### 3.5 Synchronisation

**`sync_jobs`** : `id`, `company_id`, `mapping_id`, `target_document_version_id`, `scope_key`, `input_sha256`, `status`, `backup_document_version_id`, `started_by`, `finished_at`.
- Clé d'idempotence : `UNIQUE (company_id, mapping_id, scope_key, input_sha256)`.
- **Contrôle d'exécution** : refus si `order_versions.status <> 'validated'` (RG14).

**`sync_logs`** : `sync_job_id`, `step`, `cell_ref`, `action`, `before_hash`, `after_hash`, `outcome`. **Append-only**.

### 3.6 Anomalies et validation

**`anomalies`** : `id`, `company_id`, `order_id`, `order_version_id`, `type` (`duplicate_exact`, `duplicate_candidate`, `qty_change`, `price_change`, `date_change`, `line_added`, `line_removed`, `missing_required`, `currency_mismatch`, `sum_mismatch`, `amount_mismatch`), `severity`, `status` (`open`, `accepted`, `rejected`, `resolved`), `details` (jsonb), `resolved_by`.

**`approval_requests`** : `id`, `company_id`, `subject_type`, `subject_id`, `requested_by`, `approver_id`, `decision`, `decided_at`. **Contrainte** : `CHECK (requested_by <> approver_id)`. Pas d'auto-approbation (cahier §10, `CLAUDE.md`).

## 4. Règles de données

- **Absence = NULL**, jamais zéro (cahier §7).
- **Dates distinctes** : date demandée, date confirmée, date de commande (RG10). Une colonne par date.
- **Conversion semaine → période** (exemple du cahier §6) : règle à définir. Aucune conversion sans validation (RG17).
- **Doublons existants** : avant d'ajouter une contrainte d'unicité sur `sales_orders`, lister les doublons existants. Décision du propriétaire, jamais de suppression automatique.

## 5. Points ouverts

- **D-M1** : précision de `unit_price` (2 décimales actuelles dans `product_variants.price`, `0015_variants.sql`). À confirmer par le commercial.
- **D-M2** : format et ordre des bi-tailles (KM CONCEPT). À confirmer sur le PDF de référence, non reçu.
- **D-M3** : devise fonctionnelle de chaque société (OPEN-04).
- **D-M4** : traitement d'un article non identifié : ligne créée avec `article_id = NULL` et anomalie, ou blocage.
