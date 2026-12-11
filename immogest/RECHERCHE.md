# Note de recherche — ImmoGest

**Question :** quels repères documentés appliquer à la lisibilité, à l'affichage mobile, à la protection des formulaires et à l'intégrité des données d'ImmoGest ?

**Méthode :** revue de documentation primaire (W3C, MDN, OWASP, PHP et SQLite), puis traduction des recommandations en choix vérifiables dans le projet. Sources consultées le 11 décembre 2026.

## Résultats et décisions

### Lisibilité et contraste

Le critère WCAG 2.2 AA 1.4.3 demande un rapport de contraste d'au moins 4,5:1 pour le texte courant et 3:1 pour le grand texte. La palette ImmoGest a été mesurée avec la formule de luminance relative : le contraste le plus faible documenté est celui de l'accent corail sur blanc, à 4,59:1. Le texte secondaire a été assombri jusqu'à 5,36:1. Les valeurs sont consignées dans [la charte](DESIGN.md).

### Affichage adaptatif

MDN décrit les media queries comme un outil de mise en page responsive qui adapte les styles aux caractéristiques du viewport. ImmoGest utilise des règles aux seuils de 720 px et 600 px; le formulaire de commande et la navigation ont été rendus dans Firefox à 390 × 844 px. Les tableaux larges restent défilables horizontalement pour préserver leurs colonnes.

### Protection des formulaires

OWASP recommande le modèle synchronizer token : un jeton généré côté serveur est transmis au formulaire et vérifié lors de la requête qui modifie l'état. ImmoGest applique un jeton de session aux POST. La revue du parcours d'inscription a révélé que connexion et inscription ne rendaient pas ce champ; les deux formulaires le transmettent maintenant.

### Mots de passe

La documentation PHP précise que `password_hash()` produit un hachage unidirectionnel avec les paramètres nécessaires à la vérification; `password_verify()` vérifie le mot de passe sans comparaison manuelle de hachages. Les mots de passe de compte sont hachés avant enregistrement, et le changement de mot de passe demande et vérifie l'ancien.

### Données liées

SQLite exige que les clés étrangères soient activées pour chaque connexion. `Database::pdo()` exécute `PRAGMA foreign_keys = ON`. Les lignes de commande référencent leur commande et leur bien; une commande supprime ses lignes en cascade, tandis que la suppression définitive d'un bien référencé est bloquée par l'application. La suppression logique conserve le bien et ses références.

## Limites

Cette recherche documentaire n'est pas un audit d'accessibilité, de sécurité ou de conformité. Les mesures de contraste ne couvrent que les couples consignés dans la charte. Le rendu responsive a été contrôlé sur un viewport de téléphone et ne remplace pas des essais sur appareils réels. Le scénario de démonstration reste à faire observer par une personne extérieure au binôme.

## Sources

1. W3C, [Web Content Accessibility Guidelines (WCAG) 2.2, critère 1.4.3 Contrast (Minimum)](https://www.w3.org/TR/WCAG22/#contrast-minimum).
2. MDN, [CSS media queries](https://developer.mozilla.org/en-US/docs/Web/CSS/Guides/Media_queries) et [Responsive web design](https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Responsive_Design).
3. OWASP, [Cross-Site Request Forgery Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html).
4. PHP, [password_hash](https://www.php.net/manual/en/function.password-hash.php) et [password_verify](https://www.php.net/manual/en/function.password-verify.php).
5. SQLite, [Foreign Key Support](https://www.sqlite.org/foreignkeys.html).
