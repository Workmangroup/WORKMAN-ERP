# REFERENCE_FILES_ANALYSIS — Fichiers de référence reçus

Date : 9 décembre 2026. Analyse en lecture seule des originaux. Aucun fichier source n'a été modifié.

**Reçus : 3 PDF et 2 Excel sur 9.** Non reçus : Excel E1 (ETATS DES COMMANDES 2026), E4 (OF A2600470), E5 (ORDRE 34899), E6 (PLANNING PRODUCTION KMCONCEPT).

Méthode : PDF texte lus avec `pdftotext -layout` ; PDF scanné lu page par page en image ; Excel lus avec `openpyxl` (formules et valeurs en cache), sans recalcul. Les totaux ont été recalculés à la main pour chaque ligne et chaque somme.

## 1. Synthèse

| Document | Ce qu'il est réellement | Quantité recalculée | Montant recalculé | Concordance avec le cahier |
|---|---|---|---|---|
| P1 CLINOTEST 34997 (PDF scanné, 6 pages) | Ordre de fabrication du client CLINOTEST GmbH, adressé à STID | 650 (310 + 190 + 150) | Prix d'achat vide | 650 ✔ ; 3 longueurs ✔ ; scanné allemand ✔ |
| P2 ÉCHOPPE 41712 (PDF texte, 1 page) | Commande émise par ÉCHOPPE (Bordeaux) à STID EXPORT, titrée « COMMANDE FOURNISSEUR » | 160 ✔ | 1 803,20 € ✔ | 160 ✔ ; 1 803,20 € ✔ ; 8 tailles ✔ |
| P3 KM CONCEPT A2600865 (PDF texte, 1 page) | **Commande d'achat émise par KM Concept SARL vers STID EXPORT** | 100 ✔ | 675,00 € ✔ | 100 ✔ ; 675 € ✔ ; bi-tailles ✔. Sens du flux conforme (KM Concept client) |
| E2 CLINOTESTONGOINIG ORDRES 2026 (xlsx, 3 feuilles) | Suivi des commandes CLINOTEST et historique export | Voir §3.2 | — | **Ne contient pas la commande 34997** |
| E3 COMMANDE ECHOPPE 27-11-2026 (xlsx, 3 feuilles) | Feuille « PV DE COUPE » ÉCHOPPE, plus une feuille nominative | 1 936 pièces | — | **Ne contient pas la commande 41712** |

## 2. PDF de référence

### 2.1 P1 — CLINOTEST 34997 (scanné)

Source : 6 pages en image, pas de couche texte. Lecture visuelle.

- **En-tête** : « PRODUKTIONSAUFTRAG 34997 / Normalauftrag ». Date de l'ordre 09.12.2026. Émetteur : CLINOTEST GmbH (Isernhagen). Destinataire : Societe STID Export, ZI-Oued El Hammam, TN-4022 Hammem Sousse. Conditions : « 10 Tage 3 % Skonto, 30 Tage Netto ». Livraison : « frei Haus ». Transport : DHL.
- **Article** : VKArtikel 7049503, couleur 1057 « Clino pale grey », pantalon « Style » unisexe.
- **Trois positions**, chacune avec sa longueur (code GG) et sa grille de tailles :

| Pos | GG | Longueur | Tailles renseignées | Total | Menge (PDF) | Vérification |
|---|---|---|---|---|---|---|
| 1 (p. 1) | 60 | Nor (normale) | XS 30 ; M 100 ; L 100 ; XL 50 ; 3XL 30 | 310 | 310 | ✔ |
| 2 (p. 3) | 61 | Kur (courte) | S 30 ; M 50 ; L 50 ; XL 30 ; 2XL 30 | 190 | 190 | ✔ |
| 3 (p. 5) | 62 | Lan (longue) | 2XS 20 ; S 20 ; M 40 ; L 20 ; XL 20 ; 2XL 10 ; 3XL 20 | 150 | 150 | ✔ |

**Total : 650 pièces**, conforme au cahier.

- **Tailles** : la grille de l'en-tête couvre 2XS, XS, S, M, L, XL, 2XL, 3XL, 4XL, 5XL, 3XS. Ce sont des tailles alphabétiques dans l'ordre du client, sans bi-tailles.
- **Longueurs** : trois codes utilisés dans cet ordre (GG 60, 61, 62). Le texte de gamme cite un quatrième code, « super kurze Länge » (bordeaux), non utilisé ici.
- **Tissus** (pages 2, 4, 6) : « Carrington Delta » et « X133 Tiajo » en blanc, 65 % polyester / 35 % coton, 210 g/m², 2:1 ; « Carrington Teredo » et « X133 Tiajo » en couleur, 195 g/m².
- **Prix d'achat** : la ligne « EK-Preis: » est vide sur chaque page. **Valeur NULL, aucune valeur déduite.**
- **Annotations manuscrites** (page 1) : un « 58 » entouré en rouge, « Teredo clino pale grey » en bleu, et « Pos 1-3 » en rouge. **Non interprétées.** À confirmer avec le client ou le service qui a annoté.
- **Surlignages** : des passages des pages 1, 3 et 5 sont surlignés (règle de longueur). Non interprétés comme données.

### 2.2 P2 — ÉCHOPPE 41712 (texte)

- **En-tête** : « COMMANDE FOURNISSEUR », n° 41712, du 13/11/26. **Émetteur : ÉCHOPPE (Bordeaux)**. Destinataire : STID EXPORT, Sousse.
- **Anomalie d'intitulé** : le titre dit « commande fournisseur », mais le flux est une commande de client à STID. Le cahier le classe comme client export. Cohérent avec le cahier, mais l'intitulé est trompeur.
- **Date de livraison demandée** : « 51/26 » (texte illisible). **Non interprétée.** Le champ est traité comme absent.
- **N° client** : vide. **Champ NULL.** Code fournisseur : 310.
- **Lignes** : huit tailles en colonnes (00_, 0, 1, 2, 3, 4, 5, 6), une seule référence VP762 « PAUL VESTE DE CUISINE MIXTE ML P/C », coloris BLANC. Quantités : 5 + 27 + 44 + 35 + 26 + 15 + 6 + 2 = **160** ✔.
- **Montants** : 11,27 € × chaque quantité. Somme : 56,35 + 304,29 + 495,88 + 394,45 + 293,02 + 169,05 + 67,62 + 22,54 = **1 803,20 €** ✔.
- **Franco** : « PRIX TRANSPORT INCLUS ». **Paiement** : comptant. **TVA** : 0,00 € (export).
- **Marquages** : « AVEC MARQUAGES LOGO » et « CMA », « ATTENTION TISSUS TIAJO ». Texte libre, à conserver.

### 2.3 P3 — KM CONCEPT A2600865 (texte + logo)

- **Nature du document** : « COMMANDE D'ACHAT ». Le logo de KM Concept SARL (Kaysersberg) figure en image, mais **le nom n'est pas dans la couche texte** (une recherche de « KM CONCEPT » ne trouve rien). Lu dans l'image.
- **Émetteur (acheteur)** : KM Concept SARL, logo en tête. Le texte « Nous vous passons commande de » confirme que c'est l'émetteur qui commande.
- **Destinataire (fournisseur)** : STID EXPORT, ZI Oued El Hammam, 4022 Hammam Sousse, « A l'attention de IKRAM », production@stidexport.com.
- **Sens du flux** : KM Concept → STID EXPORT, comme pour un client qui passe commande à STID. **Cohérent avec le cahier.**
- *Erreur corrigée :* une première lecture inversait acheteur et fournisseur. Le texte « nous vous passons commande » donne le bon sens.
- **Anomalie** : « Responsable : ROOT » et « Email : » vide. Le libellé « ROOT » ressemble à un compte technique, pas à une personne. **À confirmer.**
- **Délai** : vide. **Champ NULL.**
- **Lignes** : référence IP20101, « Blouse INTEGRAL PROTECT unisexe », coloris Marine / Navy blue, **quatre tailles de type bi-taille** : XS/S (20), M/L (45), XL/2XL (25), 3XL/4XL (10). Total : **100** ✔.
- **Prix** : 6,75 € HT, remise vide, prix net 6,75 €. Montants : 135,00 + 303,75 + 168,75 + 67,50 = **675,00 €** ✔.
- **Paiement** : virement à 30 jours net.

## 3. Fichiers Excel de référence

### 3.1 E3 — COMMANDE ECHOPPE 27-11-2026

Trois feuilles : « PV DE COUPE » (visible), « 41584-41585 » (visible), « Feuil2 » (**masquée**).

**Feuille « PV DE COUPE » :**

- **Bascule de type de document** : la cellule `C4` contient `TRUE`. Les formules `C1`, `A4`, `F1` et `D4` affichent « PV DE COUPE » et « ECP-IFD-07 ». Si `C4` est faux, elles affichent « BON DE COMMANDE » et « GRP-IFD 08 ». **Un même modèle sert donc deux documents, selon une cellule.** Information importante pour M06 et M14.
- **En-tête** : `F2` « Version : 00 », `F3` « Date d'application : Septembre 2021 ». Client `C7` = ECHOPPE. Date `C6` = 27/11/2026. Date de saisie `C8` = 27/11/2026. Export souhaité `C9` = 26/12/2026. `A5` = « Export ou sous-traitant : EXPORT ».
- **Sélecteur de grille** : `S11` = « Europeen ». Les cellules `T11:AC11` contiennent des formules imbriquées (cascade de `IF`) qui lisent `Feuil2!C6:D21`. `AD11` = 11, **valeur saisie**, absente de la liste « Europeen ».
- **Libellés de taille** : `T10:Z10` = XS, S, M, L, XL, 2XL, 3XL. **Ces libellés sont saisis en dur et ne changent pas quand `S11` change.** Avec une autre grille, les codes de la ligne 11 changeraient, mais les libellés resteraient. **Risque d'étiquette fausse.**
- **Lignes de commande** : lignes 12 à 70, **59 lignes** avec quantité. Colonnes : N° commande (A), patronage (B), référence (C), nom de l'article (D), tissu (F), couleur (F/G), composition (G), fournisseur (H), garnitures (I à O), commentaire (P), transfert (Q), broderie (R), « Europeen » (S).
- **Total** : `AE71` = `SUM(AE12:AE70)` = **1 936** pièces. Recalcul : identique.
- **Cellule saisie à la main** : `AE37` = 30 (valeur, pas formule) et `S37:AD37` est une **cellule fusionnée** qui contient 30 sans répartition par taille. Ligne « CHASUBLE YSIA ». **Anomalie.**
- **Commentaires répétés** (`P32` à `P36`) : « il faut bien indiquer : dans le polyamide les accessoires en matières recyclées ». **Exigence de marquage à conserver comme règle.**
- **Plage de sommes** : `AE38` à `AE41` calculent `SUM(S38:AD38)`, alors que les autres lignes calculent `SUM(T…:AD…)`. Les lignes 16 à 21 et 24 à 30 n'ont pas de formule de total. **Plages incohérentes.** Sans effet sur le total, car les colonnes S sont vides sur ces lignes.

**Feuille masquée « Feuil2 » : référentiel des grilles de tailles.** C'est une source de données réutilisable, à importer comme données de paramétrage :

| Grille (C) | Exemple de valeurs (D → M) |
|---|---|
| Europeen | 00, 0, 1, 2, 3, 4, 5, 6, 7, 8 |
| Alfa numérique | 2XS-000, XS-00, S-0, M-I, L-II, XL-III, 2XL-IV, 3XL-V, 4XL-VI, 5XL-VII |
| Numérique | 34, 36, 38 … 52 |
| Bi-Taille Numérique | 34-36, 38-40, 42-44 … 70-72 |
| Taille unique | TU |
| Roots pantalon / combinaison / jacket | UK28-EU44 … ; UK36-EU46 … |
| Coverall ZR, Jacket ZR | EU34 … EU52 |
| Boumatic Kids Coverl | 116, 128, 140, 152, 164, 176 |
| Straps company fits | XS/S, M/L, XL/2XL, 3XL |
| Ministry of defence (veste, pantalon) | 5060 8085 … ; 6575 7080 … |

Ces grilles couvrent les bi-tailles (« XS/S » etc., comme P3), les tailles numériques, les tailles uniques et les enfants. C'est la base des grilles dynamiques du cahier §7.

**Feuille « 41584-41585 » : commandes nominatives.**

- Deux commandes : CDE 41584 (marquage « AS BL794 JULY Marine », **quantité totale 40**) et CDE 41585 (marquage « ASH BL797 ROMY », **quantité totale 24**).
- Une liste de personnes avec prénom et initiale, taille codée 0 à 5, quantité. **Ces données sont personnelles.** Les noms ne sont pas reproduits dans cette analyse. Le traitement doit respecter la politique de données personnelles (matrice, point 4).

**Écarts entre E3 et P2 :**

- La référence **41712** de P2 (ÉCHOPPE, 160 pièces, VP762) **n'apparaît nulle part** dans E3. Recherche sur toutes les feuilles : zéro occurrence de « 41712 » et de « VP762 ».
- E3 contient des commandes 41818 à 41890, avec d'autres références (BL762, BL784, VP730…). **Les deux documents ne concernent pas la même commande.**
- Le cahier (§2) prévoit que « les PDF et Excel ne correspondent pas tous aux mêmes commandes ». Cette observation le confirme.

### 3.2 E2 — CLINOTESTONGOINIG ORDRES 2026

Trois feuilles : « MISSING » (A1:I13), « clinotest » (A1:M47) et « EXPORTER » (historique, données jusqu'à la ligne 831).

**Feuille « clinotest » (suivi des commandes) :**

- **En-tête de document** : `C1` = `IF(C4,"PV DE COUPE","BON DE COMMANDE")`, `F1` = `IF(C4,"ECP-IFD-07","GRP-IFD 08")`. `C4` est vide, donc « BON DE COMMANDE » et « GRP-IFD 08 ». Même modèle que E3 : **une cellule de bascule**.
- **Colonnes** : ordre (A), référence (B), poste (C), date de commande (D), nom de l'article (E), tissu (F), qualité (G), total (H), date d'export (I), et une colonne client/fournisseur (J:M) en cellule fusionnée. Valeurs observées : « STID EXPORT », « SOMICO KS », « SARRATEX ».
- **Données** : lignes 7 à 37, 31 lignes numériques.
- **Total `H38` = `SUM(H7:H34)`, valeur affichée 2 793.** La somme réelle de `H7:H37` est **2 853**. **Écart de 60 pièces** : les lignes 35 à 37 (commande 34899, 3 × 20) sont hors de la formule. **Anomalie à confirmer.**
- **Commande 34899** (lignes 34 à 37) : deux références `KA20426-7052,1` et `,2` avec une virgule décimale dans la référence. À vérifier.
- **Références mixtes** : 11 valeurs en texte, 20 en nombre (ex. `7020613` en nombre, `'7020T613GR'` en texte). Risque de perte de zéros initiaux à l'import.
- **Date d'export** : I32 « 10-12-2026 livraaison ykk » (texte libre, faute de frappe). Autres valeurs « EXPORT 12-12-2026 ».
- **Commande 34997 (P1) : absente.** Recherche sur toutes les feuilles : zéro occurrence. **Le suivi ne couvre pas la commande du PDF.**
- **Article 7049503** (article de P1) apparaît en ligne 28, commande 34867, couleur « CLINO PALE GREY », tissu TEREDO, **5 pièces**. Coïncidence d'article, pas de commande : à ne pas confondre.

**Feuille « MISSING » (manquants de tissu) :**

- Total `H13` = `SUM(H5:H12)` = **719**. Les lignes 2 et 3 (commande 34885, 157 + 15 = 172 pièces) sont **hors formule**. La somme réelle de `H2:H12` est **891**. Peut-être volontaire (lignes marquées « CONFIRMATION SAMPLE »), **à confirmer**.
- Colonne « Comment » : « MISSING FABRIC », « WE HAVE 70M IN STOCK », « MISSING FABRIC (DECEMBER OK) ». **Texte libre, à conserver.**

**Feuille « EXPORTER » (historique) :**

- Total `H831` = `SUM(H7:H830)` = **112 584**. Recalcul : identique.
- **Dates d'export incohérentes** : I40, I41, I42 = « EXPORT 17-01-2027 » (année 2027, alors que les lignes voisines disent 2026). I238 = « EXPORT 18-04-2027 ». **À confirmer : faute de frappe probable.**
- Une même commande peut apparaître sur plusieurs lignes et avec plusieurs dates d'export (ex. commande 32450, lignes 23 à 29).

## 4. Anomalies et questions pour le propriétaire

| Réf. | Document | Constat | Décision attendue |
|---|---|---|---|
| R-01 | P3 KM CONCEPT | **Clos.** KM CONCEPT est un client, et le document est une commande de KM Concept à STID EXPORT (intitulé « COMMANDE D'ACHAT » vu du côté client). Le cahier est cohérent. | Aucune. Le libellé « COMMANDE D'ACHAT » sur un document émis par un client reste à conserver tel quel. |
| R-02 | P2 ÉCHOPPE | Titre « COMMANDE FOURNISSEUR » sur une commande reçue de ÉCHOPPE. | Confirmer le sens du flux et l'intitulé à conserver. |
| R-03 | P2 vs E3 | **Réponse du propriétaire : la commande 41712 n'est pas encore saisie** dans l'Excel. Elle n'est donc pas dans E3 à ce stade. | Saisie à faire avant toute correspondance cellule par cellule. Le PDF 41712 sert de référence de saisie. |
| R-04 | P1 vs E2 | **Réponse du propriétaire : la commande 34997 n'est pas encore saisie** dans E2. | Idem. Le PDF 34997 sert de référence de saisie. |
| R-05 | E2 « clinotest » | Total H38 exclut les lignes 35 à 37 (écart 60). | Confirmer la plage correcte. Ne pas corriger sans accord. |
| R-06 | E2 « MISSING » | Total H13 exclut les lignes 2 et 3 (écart 172). | Idem. |
| R-07 | E3 « PV DE COUPE » | Libellés de taille T10:Z10 saisis en dur, non liés au sélecteur S11. | Confirmer si la grille doit suivre S11. Risque d'étiquette fausse. |
| R-08 | E3 « PV DE COUPE » | AE37 saisi à la main (30) sur une ligne fusionnée S37:AD37, sans répartition. | Confirmer la répartition par taille. |
| R-09 | E2, E3 | Feuille nominative avec prénoms et tailles. | Données personnelles : définir qui les voit et combien de temps. |
| R-10 | E2 « EXPORTER » | Dates d'export 2027 incohérentes (I40:I42, I238). | Confirmer. |
| R-11 | P1 | Trois annotations manuscrites non interprétées (« 58 », « Teredo clino pale grey », « Pos 1-3 »). | Confirmer leur signification. |
| R-12 | P3 | « Responsable : ROOT », sans email. | Confirmer s'il s'agit d'un compte technique. |
| R-13 | P2 | Date de livraison « 51/26 » illisible. | Obtenir la date correcte. Non déduite. |
| R-14 | Nom de fichier E2 | « GOINIG » : « ONGOING » probable, non confirmé. | Confirmer le nom. |
| R-15 | P1 vs cahier | Le cahier annonce 3 longueurs. Le texte de gamme en cite 4 (dont « super kurze Länge »). | Confirmer si le 4e code doit être géré. |

## 5. Ce qui est validé par ces fichiers

- Totaux de P1, P2 et P3 : **650, 160 et 100 pièces** ; montants **1 803,20 € et 675,00 €**. Recalcul exact.
- Les **grilles de tailles** existent dans le client (Feuil2 pour E3, grilles de P1 et P3). Elles couvrent alphabétique, numérique, bi-taille, enfant, taille unique.
- Un **même modèle** sert à deux types de document, selon une cellule (E2, E3).
- Les **exigences de marquage** (matières recyclées) sont des règles métier.

## 6. Ce qui reste ouvert

- Quatre Excel non reçus : E1, E4, E5, E6.
- Correspondance cellule par cellule avec le PDF : impossible tant que les commandes ne se recoupent pas (R-03, R-04).
- Aucun test logiciel exécuté.
