# EXCEL_MAPPING — STID ORDER FLOW AI

**Statut : PARTIEL.** Mise à jour : 9 décembre 2026.

**Reçus : 3 PDF et 2 Excel.** E1, E4, E5 et E6 ne sont pas des fichiers : ce sont des noms cités dans le cahier, sans fichier réel (confirmé par le propriétaire). Le périmètre des Excel de référence est donc 2 fichiers sur 2 existants. L'analyse cellule par cellule des fichiers reçus est dans `REFERENCE_FILES_ANALYSIS.md`. Les correspondances restent incomplètes : les commandes 41712 (P2) et 34997 (P1) n'apparaissent pas dans les Excel reçus.

Les fichiers originaux ne doivent pas être modifiés. Cette règle s'applique à la collecte.

## 1. Inventaire attendu (cahier §2)

| # | Nom du fichier (cahier) | Usage cible (cahier) | Statut |
|---|---|---|---|
| E1 | ETATS DES COMMANDES 2026 | État global multiclients | **Fichier inexistant** : nom cité dans le cahier seulement (confirmé par le propriétaire) |
| E2 | CLINOTESTONGOINIG ORDRES 2026 | Suivi client | **Reçu et analysé.** Nom à confirmer (R-14) |
| E3 | COMMANDE ECHOPPE 27-11-2026 | Document opérationnel, PV de coupe | **Reçu et analysé** |
| E4 | OF A2600470 LES PANTALON STRECH AVEC TISSU KLOPMAN | Document interne (OF) | **Fichier inexistant** : nom cité dans le cahier seulement (confirmé par le propriétaire) |
| E5 | ORDRE 34899 | Commande interne | **Fichier inexistant** : nom cité dans le cahier seulement (confirmé par le propriétaire). Le numéro 34899 apparaît dans E2 (lignes 34 à 37) |
| E6 | PLANNING PRODUCTION KMCONCEPT | Planning spécifique | **Fichier inexistant** : nom cité dans le cahier seulement (confirmé par le propriétaire) |

| # | Document PDF (cahier §2 et §12) | Contenu attendu selon le cahier | Statut |
|---|---|---|---|
| P1 | CLINOTEST 34997 | 650 pièces, 3 groupes de longueurs, PDF scanné allemand | **Reçu et vérifié** : 650 (310 + 190 + 150), GG 60 / 61 / 62 |
| P2 | ÉCHOPPE 41712 | 160 pièces, 1 803,20 EUR HT, 8 tailles | **Reçu et vérifié** : 160, 1 803,20 €, 8 colonnes de taille |
| P3 | KM CONCEPT A2600865 | 100 pièces, 675 EUR HT, bi-tailles | **Reçu et vérifié** : 100, 675,00 €. Commande de KM Concept à STID EXPORT (R-01 clos) |

Les valeurs du cahier sont **vérifiées** sur les documents reçus. Les commandes des PDF ne figurent pas dans les Excel reçus (R-03, R-04).

## 2. Grille d'inventaire à remplir pour chaque fichier

Chaque fichier reçu fait l'objet d'une fiche. Une cellule non renseignée reste vide. Une information absente n'est pas déduite.

| Champ | Contenu attendu |
|---|---|
| Identifiant | E1 à E6 ou P1 à P3 |
| Nom exact | Nom du fichier tel que reçu |
| Empreinte | SHA-256 du fichier original (à calculer à la réception) |
| Feuilles | Nom, visibilité (visible ou masquée), nombre de lignes et de colonnes utiles |
| En-têtes | Ligne et cellules d'en-tête |
| Ligne de départ | Première ligne de données |
| Cellules fusionnées | Plages (par exemple `A1:D1`) et rôle |
| Formules | Cellule, formule, rôle (total, reste, conversion, recherche) |
| Plages nommées | Nom, plage |
| Listes de validation | Cellule ou plage, source de la liste |
| Protections | Feuille protégée ou non, colonnes déverrouillées |
| Saisies manuelles | Cellules remplies à la main, et leur rôle (à protéger) |
| Formats | Dates, devises, séparateurs décimaux, formats de taille |
| Granularité | Commande, article, couleur, taille, longueur |
| Clés de correspondance candidates | Numéro de commande, référence client, référence interne, couleur |
| Correspondance PDF | Quels PDF ce fichier concerne, et sur quelle preuve |
| Anomalies | Référence de cellule et description |

## 3. Ce qui ne peut pas être affirmé aujourd'hui

- **Aucune correspondance cellule par cellule** n'est établie. Le cahier (§2) prévoit qu'elle sera vérifiée en phase 0.
- **Les numéros de commande communs ne sont pas établis.** Le cahier indique que les PDF et les Excel ne correspondent pas tous aux mêmes commandes.
- **Les formules ne sont pas connues.** Par conséquent, aucune règle de calcul n'est proposée.

## 4. Exigences de conception du module M12 (à valider)

Tirées du cahier §6. Elles ne sont pas encore implémentées.

**Modes d'écriture :** nouveau fichier, ajout de lignes, mise à jour de lignes existantes, synchronisation partielle, export complet, simulation sans écriture.

**Idempotence :** clé stable = société + client + commande + identifiant de ligne ou regroupement validé. Une relance ne crée pas de doublon.

**Protection des données manuelles :** une valeur vide ne doit pas écraser une donnée manuelle. Les colonnes protégées sont déclarées dans `protected_columns`.

**Avant chaque écriture :**

1. Sauvegarde horodatée du fichier, avec son empreinte SHA-256.
2. Contrôle de concurrence : l'empreinte est recalculée juste avant écriture. Si elle a changé depuis la lecture, l'écriture est refusée.
3. Écriture limitée à la plage déclarée dans le mapping. Hors périmètre : refus.
4. Journal détaillé (`sync_logs`).

**Préservation :** formules, mises en page, fusions, couleurs, bordures, listes déroulantes, feuilles protégées. **Risque technique :** PhpSpreadsheet ne garantit pas la fidélité de tous les objets (macros VBA, segments, certains graphiques et tableaux croisés). À tester sur des copies avant toute mise en production.

**Restauration :** la version précédente reste disponible et restaurable. Test de restauration obligatoire (`TEST_PLAN.md`).

**Accès aux fichiers :** le serveur ne doit pas supposer qu'il peut lire les fichiers des postes utilisateurs. Si un fichier est sur un poste ou un partage inaccessible, il faut un connecteur autorisé ou un import/export (cahier §6).

## 5. Décisions requises

| Réf. | Question |
|---|---|
| D-E1 | **Où vivent aujourd'hui les 6 fichiers Excel ?** Poste local, partage réseau, ou autre ? Quel mode d'échange est acceptable : dépôt manuel, dossier partagé, connecteur ? |
| D-E2 | Qui écrit dans chaque fichier, et quelles colonnes sont saisies à la main ? |
| D-E3 | Le fichier de suivi `E2` et le fichier `E5` sont-ils mis à jour par l'ERP, ou seulement lus ? |
