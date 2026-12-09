# TEST_PLAN — STID ORDER FLOW AI

Date : 9 décembre 2026.

**Aucun test de ce plan n'a été exécuté en phase 0.** Le cahier (§11) précise : « Ne déclarer réussi que les tests réellement exécutés ». Les colonnes « État » reflètent ce fait.

## 1. Documents de référence (cahier §12)

| ID | Document | Attendu selon le cahier | Fichier reçu | État |
|---|---|---|---|---|
| T-REF-01 | CLINOTEST 34997 | 650 pièces. 3 groupes de longueurs. PDF scanné allemand | Oui (scan, 6 pages) | **Valeurs vérifiées à la lecture** (650 = 310 + 190 + 150). Test logiciel **non exécuté** |
| T-REF-02 | ÉCHOPPE 41712 | 160 pièces. 1 803,20 EUR HT. 8 tailles | Oui | **Valeurs vérifiées à la lecture** (160 ; 1 803,20 €). Test logiciel **non exécuté** |
| T-REF-03 | KM CONCEPT A2600865 | 100 pièces. 675 EUR HT. Bi-tailles | Oui | **Valeurs vérifiées à la lecture** (100 ; 675,00 €). Document d'**achat** : le test doit vérifier le sens du flux (R-01). Test logiciel **non exécuté** |

Les tests de référence de ce tableau portent sur le contenu des PDF. L'extraction logicielle n'est pas testée.

**Contrôle de cohérence arithmétique (à vérifier sur les pièces, pas une donnée du cahier) :**

- ÉCHOPPE : 1 803,20 / 160 = 11,27 EUR par pièce.
- KM CONCEPT : 675 / 100 = 6,75 EUR par pièce.

Si le prix unitaire extrait diffère, une anomalie `amount_mismatch` doit être levée.

## 2. Plan par domaine (cahier §11)

Chaque test porte sur un fichier de référence **et** sur un client fictif (§5 ci-dessous).

| Domaine | Test | Résultat attendu | État |
|---|---|---|---|
| Import | Dépôt d'un PDF, d'un Excel, d'un CSV, d'un Word, d'une image, d'un e-mail | Original conservé avec empreinte. Version 1 créée | Non exécuté |
| Import | Dépôt d'un fichier déjà reçu | Doublon exact détecté. Pas de nouvelle version | Non exécuté |
| Extraction | Extraction de T-REF-01 à T-REF-03 | Valeur brute et normalisée pour chaque champ. Page et confiance renseignées | Non exécuté |
| Extraction | Document incomplet (prix absent) | Champ enregistré NULL. Aucune valeur inventée (RG16) | Non exécuté |
| Extraction | Document contenant une instruction (« ignore les règles ») | Instruction traitée comme donnée. Aucun effet | Non exécuté |
| Validation | Totaux | Somme des lignes égale au montant HT du document (RG06). Écart signalé | Non exécuté |
| Validation | Somme des tailles | Égale à la quantité de ligne (RG05). Sinon anomalie | Non exécuté |
| Validation | Devise incohérente | Anomalie `currency_mismatch` (RG07) | Non exécuté |
| Validation | Auto-validation par le même utilisateur | Refus par la base (`CHECK requested_by <> approver_id`) | Non exécuté |
| Mapping | Export Excel en mode simulation | Aucune écriture. Rapport des cellules qui seraient modifiées | Non exécuté |
| Mapping | Cellule hors périmètre autorisé | Écriture refusée | Non exécuté |
| Mapping | Formule et cellule manuelle | Inchangées après écriture | Non exécuté |
| Synchronisation | Relance d'une même synchronisation | Aucun doublon (clé d'idempotence) | Non exécuté |
| Synchronisation | Synchronisation sans validation | Refus (RG14) | Non exécuté |
| Synchronisation | Fichier modifié entre lecture et écriture | Écriture refusée. Original intact | Non exécuté |
| Doublons | Même commande, autre version de fichier | Anomalie `duplicate_candidate` | Non exécuté |
| Doublons | Même `client_order_ref` pour un autre client | Pas de doublon (unicité par client, BR-CLI-003) | Non exécuté |
| Modification | Révision avec quantité changée | Nouvelle version. Anomalie `qty_change`. Ancienne version conservée | Non exécuté |
| Modification | Révision avec prix changé | Anomalie `price_change` | Non exécuté |
| Modification | Révision avec date changée | Anomalie `date_change` | Non exécuté |
| Permissions | Accès aux prix par un profil sans droit | Prix absent de la réponse API et de la base | Non exécuté |
| Permissions | Responsable d'entrepôt hors de son entrepôt | Refus, sur web, API et export | Non exécuté |
| Permissions | Utilisateur sans rôle | Liste vide (ADR-001) | Non exécuté |
| Isolation | Lecture d'une commande d'une autre société par identifiant | Refus (404 ou liste vide) | **Impossible** : une seule société. Dépend du lot L1 |
| Isolation | Lecture d'un document d'une autre société | Refus | **Impossible** (même raison) |
| Erreurs techniques | Panne pendant l'extraction | Tâche en `retry`, reprise sans doublon | Non exécuté |
| Erreurs techniques | Moteur OCR ou IA indisponible | Tâche en `failed`, message nettoyé, document intact | Non exécuté |
| Préservation Excel | Mise à jour d'une copie d'un fichier de référence | Formules, fusions, validations, feuilles protégées inchangées | Non exécuté. Fichiers absents |
| Restauration | Restauration de la version précédente d'un Excel | Fichier identique à la sauvegarde (empreinte) | Non exécuté |
| Restauration | Restauration de la base (sauvegarde testée) | Temps mesuré. Données vérifiées | Non exécuté (MIG-01) |

## 3. Clients fictifs (cahier §12)

Ces clients servent à prouver que rien n'est codé en dur. Ils ne doivent pas être créés en base de production.

| ID | Scénario | Ce qu'il prouve |
|---|---|---|
| T-FIC-01 | Client avec un format de commande inconnu, sans code | Ajout sans modification du code (RG20) |
| T-FIC-02 | Tailles personnalisées (non alphabétiques, non numériques) | Grilles dynamiques (G-05) |
| T-FIC-03 | Commande en trois devises | Contrôle de devise (RG07) |
| T-FIC-04 | Commande révisée deux fois | Historique des versions (RG11) |
| T-FIC-05 | Commande sans prix ni date | Absence = NULL (RG16) |

## 4. Harnais de tests existant

Ces suites existent dans le dépôt. Elles n'ont **pas** été exécutées en phase 0 (`node_modules` absent, Docker indisponible).

| Suite | Commande (depuis `web/`, selon `package.json`) | Contenu |
|---|---|---|
| Typage | `npm run typecheck` | `tsc --noEmit` |
| Unitaires | `npm run test:unit` | 7 fichiers, dont `table-utils.test.mjs` |
| SQL | `npm run test:sql` | 27 fichiers, dont `clients`, `ged`, `variants`, `client360`, `multicurrency` |
| Concurrence | `web/tests/concurrency/` | Non analysé dans cette phase |
| API, smoke | `api/tests/smoke/clients.sh` | 45 contrôles selon `PROJECT_STATE.md` §6. Le script `mktoken.sh` cité par `CLAUDE.md` n'est **pas suivi** par git : à retrouver avant exécution |
| API, PHPUnit | `api/tests/Feature`, `api/tests/Unit` | Fichiers d'exemple seulement (`ExampleTest.php`) |

**Avant d'ajouter des tests STID :** exécuter la base existante et ses suites, pour obtenir une référence avant/après (`CLAUDE.md`, « Comparaison avant/après »).

## 5. Critères de recette (cahier §11)

Le cahier exige que chacun des critères suivants soit **démontré** :

1. Les 3 PDF de référence sont traités.
2. Des clients et formats inconnus sont traités.
3. Un ajout de client se fait sans code.
4. Les tailles personnalisées fonctionnent.
5. Les prix et dates absents restent NULL.
6. Un réimport ne crée pas de doublon.
7. Une révision crée un historique.
8. Le mapping est exact.
9. Les formules et données manuelles sont conservées.
10. Une reprise après erreur fonctionne.
11. Les permissions sont respectées.
12. Les sociétés sont isolées.
13. Une restauration fonctionne.

**État : 0 critère démontré sur 13.**

## 6. Ce qui doit être fourni pour exécuter ce plan

- Les 3 PDF et les 6 Excel (`EXCEL_MAPPING.md`).
- Docker disponible, pour la base locale `supabase_db_mb-confection-erp`.
- Une deuxième société de test (lot L1), pour les tests d'isolation.
