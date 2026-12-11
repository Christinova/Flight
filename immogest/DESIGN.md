# Charte visuelle ImmoGest

Maquettes : [tableau de bord bureau](maquettes/tableau-de-bord.svg) · [formulaire de commande mobile](maquettes/commande-mobile.svg).

## État de l'étape 9

- [x] Charte d'une page : logo, couleurs et ton ci-dessous.
- [x] Boutons, champs et tableaux harmonisés.
- [x] Contrastes du texte mesurés et consignés ci-dessous.
- [x] Affichage sur téléphone vérifié dans Firefox à 390 × 844 px (connexion et formulaire de commande).
- [ ] Parcours de commande à faire tester par une personne extérieure au binôme.

## Identité

- **Logo :** nom « ImmoGest » accompagné d'un pictogramme de maison, dans l'en-tête.
- **Couleur principale :** vert profond `#18332f` pour l'en-tête et les titres; vert `#167a68` pour les actions principales.
- **Couleur d'accent :** corail `#bc573e` pour les états de survol et les repères d'attention. Le rouge `#a9362c` est réservé aux actions destructives.
- **Fond et surfaces :** fond vert très pâle `#f2f7f5`, cartes blanches et bordures `#dce7e2`.
- **Ton des messages :** français simple, poli et direct. Les confirmations nomment l'action et son résultat; les erreurs indiquent la prochaine étape utile.

## Composants

- Trois niveaux d'action : bouton principal vert, bouton secondaire menthe, bouton destructif rouge. `petit` ne change que la taille.
- Les libellés des champs restent visibles; les champs et sélecteurs partagent hauteur, bordure et focus clavier.
- Les tableaux partagent les mêmes en-têtes, bordures et espacement. Sur petit écran, leur conteneur autorise le défilement horizontal.
- Les cartes de produit, confirmations, détails et formulaires utilisent les mêmes surfaces, bordures et rayons.

## Contraste mesuré

Ratios calculés avec la formule de luminance relative WCAG 2.x (outil de calcul local), arrondis à deux décimales. Cible WCAG AA pour le texte courant : 4,5:1.

| Texte | Fond | Ratio |
|---|---|---:|
| Texte discret `#5b6f68` | Blanc `#ffffff` | 5,36:1 |
| Action principale `#167a68` | Blanc `#ffffff` | 5,23:1 |
| Lien `#10584d` | Blanc `#ffffff` | 8,32:1 |
| Accent `#bc573e` | Blanc `#ffffff` | 4,59:1 |
| Blanc `#ffffff` | Bouton destructif `#a9362c` | 6,46:1 |
| Texte de statut réservé `#82551a` | `#fff5dc` | 5,93:1 |

## Téléphone et parcours de commande

La navigation passe en colonne sous 720 px; les formulaires empilés et les cartes de location passent en une colonne sous 600 px. Les tableaux conservent leur lisibilité par défilement horizontal.

**Scénario à faire tester :** une personne qui n'a pas participé au développement se connecte, ouvre « Commandes », crée une commande avec un bien et une quantité de 2, puis valide. Donner seulement cette consigne : « Enregistrez une commande pour deux unités de l'un des biens proposés. » Ne pas guider la personne; noter où elle hésite et si elle comprend le résultat.

**Fiche de retour à remplir après le test :**

| Observation | Notes |
|---|---|
| Date et appareil | … |
| Résultat (réussi / partiel / non abouti) | … |
| Étape où la personne a hésité ou demandé de l'aide | … |
| Commentaire spontané de la personne | … |
| Correction apportée après le test | … |

**Remarques et corrections réalisées :** le formulaire de connexion a été complété avec le jeton CSRF requis, découvert manquant lors du parcours. La création interne d'une commande a ensuite abouti (commande brouillon, une ligne, quantité 2) sur une copie temporaire de la base. Le test avec une personne extérieure au binôme reste à faire; aucun retour utilisateur n'est inventé.
