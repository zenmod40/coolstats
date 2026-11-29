# Changelog CoolStats

Toutes les évolutions notables du module sont listées ici.
Format inspiré de [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/), versions [SemVer](https://semver.org/lang/fr/).

## [1.1.1] — 2026-11-27

### Sécurité

- **Noms du catalogue échappés dans tous les thèmes.** Dans le back-office, PrestaShop n'échappe pas les variables des gabarits : un nom de produit piégé (guillemet suivi d'un attribut HTML, accepté par PrestaShop 9 ou écrit directement en base par un import) pouvait exécuter du script chez l'admin qui ouvrait le dashboard, via le bloc « Souvent vendus ensemble ». Noms et références de produits, états de commande, moyens de paiement, transporteur, catégorie du résumé Cozy et nom de marque sont maintenant échappés partout.
- **Test de connexion Matomo : le jeton ne passe plus dans l'adresse.** Il part dans le corps d'une requête POST, donc ni dans les journaux du serveur ou d'un proxy, ni dans la console du navigateur. La connexion de test se fait en IPv4, la seule famille d'adresses contrôlée : une adresse IPv6 interne ne peut plus servir de repli.
- **Actions qui modifient en POST uniquement.** Changer de thème ou réinitialiser ses sections ne se déclenche plus par un simple lien.
- **Recherche de produit limitée aux boutiques de l'employé** en multi-boutique.
- **Export CSV en latin1** : la protection contre les formules s'applique après la conversion d'encodage, qui pouvait transformer un caractère voisin en `=`.
- **Exports CSV protégés contre l'injection de formules.** Un nom de produit, une référence ou un EAN qui commence par `=`, `+`, `-` ou `@` pouvait être exécuté comme une formule à l'ouverture du fichier dans Excel. Ces valeurs sont maintenant précédées d'une apostrophe, dans l'export du top produits comme dans l'export de chaque tableau. Les nombres, négatifs compris, restent des nombres.
- **Plus aucun appel externe depuis le dashboard.** Bootstrap, les icônes, Chart.js, SortableJS et les polices des thèmes sont livrés avec le module, au lieu d'être chargés depuis jsdelivr et Google Fonts. Le dashboard fonctionne sans ces services, et l'adresse IP de l'utilisateur ne leur est plus transmise. Les icônes sont livrées au seul format woff2, que lisent tous les navigateurs pris en charge par le back-office.
- **Matomo : le jeton ne suit plus les redirections.** Les appels du dashboard à Matomo refusent désormais une redirection, comme le faisait déjà le test de connexion : le jeton d'accès ne peut pas être renvoyé vers un autre serveur.
- **Jeton Matomo et clé Google Analytics jamais réaffichés.** La page de configuration ne renvoie plus ces secrets au navigateur : le champ indique qu'une valeur est enregistrée, le laisser vide la garde, une case permet de l'effacer. Le test de connexion Matomo n'utilise le jeton enregistré que vers l'adresse enregistrée.
- **Matomo : le jeton ne part que vers l'adresse saisie dans CoolStats.** L'adresse de CoolTrack sert à pré-remplir le formulaire et n'est plus reprise en cours de route. À la mise à jour, une boutique qui s'appuyait sur cette reprise reçoit l'adresse et le numéro de site de CoolTrack dans sa propre configuration.
- **Onglet Modules ZM40 : liens en https uniquement, icônes chargées depuis zm40.com seulement** et plus du tout quand les appels réseau sont désactivés.

### Corrigé

- **Suppression d'un panier abandonné dans les thèmes Terminal et Neo-brutalist.** La corbeille manquait sur les lignes du top des paniers à relancer.
- **Erreurs du serveur affichées partout.** Une zone qui ne s'actualise pas le dit et propose « Réessayer » au lieu de garder les anciens chiffres sans prévenir. Changer de thème, enregistrer ses sections ou supprimer un panier ne reste plus bloqué sur un indicateur de chargement en cas d'erreur, et le message reçu du serveur (droits insuffisants par exemple) est affiché.
- **Navigation au clavier.** Les cartes et lignes cliquables (indicateurs, transporteurs, pays, titres repliables) s'atteignent avec Tab et s'activent avec Entrée ou Espace, le focus est toujours visible, et les boutons à icône seule ont un nom lu par les lecteurs d'écran.
- **Header compact sur mobile.** Sur petit écran, le header n'est plus collant, ses marges sont réduites et la date est masquée : il laisse la place aux chiffres.
- **Suppression complète d'un panier abandonné.** Le panier est supprimé par PrestaShop lui-même : ses règles panier et ses personnalisations, fichiers compris, partent avec lui au lieu de rester orphelines en base.
- **Préférences de sections conservées.** En quittant le mode personnalisation juste après avoir coché ou décoché une section, la page attend la fin de l'enregistrement avant de se recharger. Sur un serveur lent, le choix pouvait être perdu.
- **Filtres changés rapidement.** Seule la réponse à la dernière demande s'affiche, dans les sections comme dans la recherche de produit : une réponse plus ancienne ne remplace plus la plus récente.
- **Dates de l'adresse validées.** Une date qui n'existe pas (2026-02-30) est ignorée au profit de la période par défaut, et une période inversée est remise dans l'ordre.
- **Droits sous thirty bees et PrestaShop 1.6.** Les actions du dashboard suivent les droits du profil sur l'onglet, comme le reste du back-office.
- **Erreur du serveur signalée comme telle.** Une erreur 500 affiche « Erreur du serveur » au lieu de passer pour une session expirée et de recharger la page.
- **Index des connexions.** L'index que PrestaShop ou thirty bees crée déjà sur la date des connexions est reconnu, et le doublon créé par CoolStats est supprimé. Le bouton « Créer/vérifier l'index » n'enregistre plus la configuration en même temps, et la page rouvre l'onglet d'où il a été cliqué.
- **Exclusion d'adresses IP du trafic natif.** Elle ne fonctionnait pas : PrestaShop enregistre l'adresse des visites sous forme de nombre, comparée jusqu'ici au texte saisi. Une adresse exacte ou une plage comme `192.168.*` est maintenant bien retirée des visites.
- **Multi-boutique : contacts SAV de toutes les boutiques sélectionnées.** Les sections Relation client et Courbe des demandes SAV ne comptaient que la boutique courante quand un groupe ou toutes les boutiques étaient sélectionnés.

### Ajouté

- **Thème Simple, clair et sombre.** Propre et efficace, dans l'esprit du back-office PrestaShop : panneaux blancs, angles de 4 px, cyan PrestaShop et police du système, sans effet ni police à charger. Il se choisit dans l'onglet Apparence ou depuis le dashboard.
- **Pied de la page de configuration de nouveau affiché**, avec le badge de la charte cybersécurité responsable (TouchWeb). L'image est livrée avec le module : aucun appel externe.

## [1.1.0] — 2026-10-11

### Ajouté

- **Caisse Kerawen dans le dashboard.** Sur une boutique équipée de la caisse Kerawen, deux sections apparaissent d'elles-mêmes ; sans Kerawen, rien ne change. Les chiffres sont recalculés à partir des écritures de vente fiscales (NF525) enregistrées par Kerawen, et non repris des totaux qu'affiche son interface.
- **Section « CA fiscal caisse ».** CA total, magasin et web, TVA collectée, nombre de ventes et panier moyen magasin, en HT ou en TTC selon le réglage du module, avec la tendance par rapport à la période de comparaison. Une ligne par caisse et une courbe magasin / web. Ce sont les ventes, avoirs et corrections enregistrés par la caisse sur la période : la référence pour la comptabilité et la TVA.
- **Section « TVA caisse par mois ».** Total HT, TVA et TTC par mois et par taux, avec la part du magasin et celle du web. L'export CSV donne une ligne par mois et par taux, montants à la virgule, prêt à transmettre au comptable.
- **Contrôle des données caisse.** Un bouton « Contrôle caisse » dans l'en-tête de la section CA fiscal caisse, avec une pastille verte ou rouge, ouvre le détail de quatre contrôles menés sur tout l'historique : des lignes d'articles rattachées à la vente d'une autre commande, un total de vente qui ne correspond pas à ses lignes, des ventes caisse validées dans PrestaShop absentes du journal Kerawen, et un trou dans le journal pendant que la boutique reçoit des commandes. Chaque anomalie est affichée avec son nombre de cas et le montant concerné. Une incohérence de ce type peut fausser le CA affiché par Kerawen pendant des mois sans le moindre signal.
- **Alerte sur le tableau de bord PrestaShop.** Si un contrôle est en rouge, le panneau CoolStats de la page d'accueil du back-office l'indique, avec un lien qui ouvre le détail. Le statut est recalculé au plus une fois par heure.
- **Réglage du seuil de trou dans le journal**, dans l'onglet Comportement (7 jours par défaut), affiché seulement quand Kerawen est installé.
- **Produits exclus des classements.** Un produit technique vendu comme un article, des frais de port facturés en caisse par exemple, pouvait sortir en tête des meilleures ventes ou devenir le produit star. Un réglage de l'onglet Comportement permet de le retirer des classements (meilleures ventes, catégories, produits remarquables, meilleures marges) : on le cherche par nom, référence ou EAN. Les chiffres d'affaires, les totaux et les pourcentages ne changent pas.
- **Trafic : un bouton vers la configuration et la vraie raison d'une panne.** Sans source de trafic, la section propose d'aller la configurer, pour les employés qui en ont le droit. Si Matomo ou Google Analytics est choisi mais ne répond pas, elle indique pourquoi (serveur injoignable, jeton refusé, réglages incomplets) au lieu d'annoncer qu'aucune source n'est configurée. Matomo et Google Analytics n'y sont plus marqués « bientôt ».
- **Matomo reprend les réglages de CoolTrack.** Si le module CoolTrack envoie déjà les visites à Matomo, l'adresse du serveur et le numéro du site sont repris de sa configuration : il ne reste qu'à coller un jeton de lecture.
- **Matomo : visiteurs en direct et erreurs affichées.** L'en-tête de la section Trafic indique les visiteurs des 30 dernières minutes, lus en direct dans Matomo : on voit tout de suite si le suivi fonctionne, sans attendre le calcul des rapports. Si Matomo répond par une erreur (droit manquant sur le site, par exemple), le message s'affiche au-dessus des chiffres au lieu de zéros sans explication.
- **CA commandes et CA fiscal caisse, côte à côte et expliqués.** Avec Kerawen, le chiffre d'affaires du bandeau s'appelle « CA commandes » (les commandes passées sur la période, à leur montant actuel) et le bloc Kerawen « CA fiscal caisse » (les ventes, avoirs et corrections enregistrés par la caisse, la référence pour la comptabilité et la TVA). L'écart entre les deux s'affiche dans le bloc Kerawen et se détaille au clic : avoirs et corrections sur des commandes d'autres périodes, commandes dans un état non compté par CoolStats, commandes sans écriture fiscale, autres écarts. Sans Kerawen, les libellés ne changent pas.
- **États payés non comptés.** L'onglet États de la configuration signale les états que PrestaShop considère comme payés mais qui ne sont pas cochés comme valides : leurs commandes manquent au chiffre d'affaires. CoolStats ne coche rien à votre place.

CoolStats ne fait que lire les tables de Kerawen : aucune écriture, aucune correction.

### Modifié

- **Le nombre de commandes ne compte plus que les commandes valides**, comme le chiffre d'affaires et le panier moyen. Il comptait jusqu'ici toutes les commandes de la période, annulées et non payées comprises, si bien qu'il ne correspondait pas au CA affiché à côté. Le chiffre baisse donc sur la plupart des boutiques, de même que sa tendance, le texte d'accroche des thèmes Cozy et Editorial et le panneau du tableau de bord PrestaShop.
- **Taux de retour** : les commandes remboursées sont rapportées aux commandes valides plus les remboursées, c'est-à-dire aux ventes réellement conclues. Les commandes annulées ou jamais payées ne gonflent plus le dénominateur.
- **Taux de conversion du trafic.** Seules les commandes passées en ligne sont rapportées aux visiteurs : les ventes de la caisse Kerawen en magasin, sans visite du site derrière elles, le faisaient dépasser 100 %. Avec Matomo, il ne compte aussi les commandes qu'à partir du premier jour où des visites sont enregistrées : un suivi installé en cours de période ne rapporte plus toutes les commandes à quelques jours de visites.
- **Activité récente toujours en direct.** Le bloc montre les derniers mouvements de commandes au moment où on le consulte, quelle que soit la période choisie : sur un mois passé, il affichait les mouvements du dernier jour de ce mois.

### Corrigé

- **Matomo : sources de trafic de nouveau remplies.** Le connecteur appelait une méthode de l'API Matomo renommée depuis Matomo 4 (`Referrers.getRefererType`) : l'erreur passait inaperçue et les entrées directes manquaient aux sources de trafic. Elle appelle désormais `Referrers.getReferrerType`.
- **Badge de tendance dans les tuiles.** Dans les sections Relation client et CA fiscal caisse, le pourcentage d'évolution se posait par-dessus le montant au lieu de le suivre.
- **Feuilles de style et scripts après une mise à jour.** Ils sont désormais rechargés dès qu'ils changent : il n'est plus nécessaire de vider le cache du navigateur pour voir le dashboard à jour.

## [1.0.12] — 2026-10-07

### Modifié

- **Onglet « Modules ZM40 » toujours présent**, comme sur les autres modules ZM40 : la liste des modules d'abord, puis l'interrupteur réseau, qui quitte l'onglet Avancé. L'onglet disparaissait quand la liste était vide.
- **Interrupteur réseau coupé : la liste des modules reste affichée.** Il arrête seulement sa mise à jour depuis zm40.com ; avant, la liste disparaissait. Composant commun ZM40 1.4.

## [1.0.11] — 2026-09-30

### Sécurité

- **Correctif de sécurité, mise à jour recommandée.** Les libellés de trafic venus de Google Analytics 4 et de Matomo (sources, titres de pages) étaient affichés sans être neutralisés dans le tableau de bord : un visiteur pouvait y faire apparaître du code exécuté dans le navigateur des employés. Ils sont désormais échappés, comme les résultats des boutons « Tester la connexion ». Le détail sera publié ultérieurement dans une note de sécurité.
- **Droits des employés.** Tester une connexion Matomo ou GA4 et changer le thème visuel exigent le droit de modification sur l'onglet CoolStats ; supprimer un panier abandonné, le droit de suppression. Le simple droit de consultation suffisait jusqu'ici.
- **Test Matomo.** L'adresse testée doit être en http(s) et pointer vers un serveur public : les adresses locales ou de réseau interne sont refusées, et les redirections ne sont plus suivies.
- **Multiboutique.** Un employé limité à certaines boutiques ne voit plus que leurs statistiques, clients et paniers ; il voyait jusqu'ici ceux de toutes les boutiques.

## [1.0.10] — 2026-09-22

### Ajouté

- **Le panneau du tableau de bord PrestaShop peut occuper toute la largeur.** Ses six indicateurs sont dessinés pour tenir sur une seule ligne, ce que PrestaShop ne permet pas par défaut : il réserve une partie de la zone centrale à la colonne marketplace, et les tuiles se tassent. Une option dans l'onglet Apparence élargit la zone à toute la page, pour les boutiques qui ont retiré cette colonne. Désactivée par défaut, le tableau de bord reste inchangé tant qu'on n'y touche pas.
- **CoolStats peut remplacer le tableau de bord de PrestaShop.** Une option de l'onglet Apparence installe le dashboard complet — graphiques, filtres et personnalisation compris — sur la page d'accueil du back-office, à la place du calendrier, des prévisions, de l'activité et de la colonne marketplace. Les blocs natifs ne sont pas laissés à côté : leur calendrier et les filtres de CoolStats donneraient deux périodes concurrentes, donc deux chiffres pour la même boutique. Désactivée par défaut, et la décocher rétablit le tableau de bord d'origine. La page d'accueil charge alors toutes les sections du dashboard à chaque visite, ce qui peut être long sur un gros catalogue.
- **La bande d'indicateurs du tableau de bord peut être masquée.** Une option la retire pour qui ne garde que le tableau de bord natif. Elle reste affichée par défaut, y compris sur les boutiques mises à jour, et s'efface d'elle-même quand CoolStats remplace le tableau de bord, où le dashboard porte déjà ces chiffres.
- **Le top produits se détaille par déclinaison.** Un interrupteur « Par déclinaison » dans l'entête de la section, à côté de Volume / CA, remplace la ligne par produit par une ligne par combinaison vendue, avec sa propre référence et son propre code-barres. La vue par produit reste celle par défaut, et l'export CSV suit le mode affiché.

### Corrigé

- **La référence et le code-barres du top produits désignaient une déclinaison prise au hasard.** PrestaShop enregistre dans la ligne de commande la référence de la déclinaison vendue : sur un produit décliné, le tableau en retenait une arbitrairement et l'affichait en face d'une quantité qui cumulait toutes les autres. La vue par produit montre désormais la référence et le code-barres du produit, et la vue par déclinaison ceux de la combinaison.
- **Le diagnostic de trafic laissait croire que le module `statsdata` était nécessaire.** Il affichait « Installé mais inactif » en orange même quand la source de trafic sélectionnée n'était pas celle de PrestaShop — un avertissement sans objet, puisque les commandes, le chiffre d'affaires, les clients et les produits ne dépendent jamais de ce module. La ligne reste neutre tant que la source native n'est pas retenue, et le panneau dit désormais à quoi ces informations se rapportent.

## [1.0.9] — 2026-09-02

### Ajouté

- **Les indicateurs clés s'affichent sur le tableau de bord natif de PrestaShop.** Jusqu'ici le module n'était joignable que par son onglet, et la page d'accueil du back-office restait celle des modules natifs. CoolStats occupe désormais la zone centrale du tableau de bord avec un panneau au style PrestaShop : commandes, chiffre d'affaires, articles par panier, panier moyen et taux de retour, chacun avec sa tendance, et un bouton vers le dashboard complet. Changer la période dans le calendrier natif rafraîchit les valeurs sans recharger la page, comme le faisaient les modules de tableau de bord livrés avec PrestaShop. La tendance suit le mode de comparaison réglé dans le module, pas les dates de comparaison du calendrier natif. Les installations existantes sont accrochées automatiquement à la mise à jour.

## [1.0.8] — 2026-08-29

### Ajouté

- **Compteur de progression pendant le rechargement du tableau de bord.** Changer de période ou de filtre recharge toutes les sections en parallèle, et le seul retour visuel était un léger estompage des cartes : sur un gros catalogue, l'attente pouvait laisser croire que rien ne se passait. Un compteur « n/total » s'affiche désormais dans la barre de filtres et avance à mesure que les sections répondent, puis disparaît une fois la dernière arrivée.

### Modifié

- **Reformulation des textes d'interface.** Plusieurs messages faisaient parler le module de lui-même à la troisième personne ou justifiaient un choix de conception au lieu d'indiquer quoi faire. L'écran vide de la section Trafic, par exemple, expliquait une préférence du module ; il indique maintenant simplement quels outils connecter. Le tutoiement résiduel a été aligné sur le vouvoiement employé partout ailleurs, y compris dans les variantes Terminal et Neo-brutalist, qui avaient divergé.
- **Retrait du nom d'un outil tiers dans le bloc des marges.** Le message affiché quand le prix d'achat est absent citait un logiciel de gestion en exemple. Un module n'a pas à nommer un éditeur tiers dans son interface : la phrase parle désormais de « votre outil de gestion ». La variante Terminal disait déjà cela, les deux textes sont réalignés.

### Corrigé

- **Les feuilles de style et le script du tableau de bord étaient servis depuis le cache du navigateur après une mise à jour.** Ils étaient chargés sans indication de version, si bien qu'une correction pouvait rester invisible tant que l'utilisateur ne forçait pas le rechargement de la page. Le numéro de version est maintenant présent dans leur adresse.
- Le numéro de version déclaré dans `config.xml` était resté à 1.0.6 alors que le module annonçait 1.0.7.

## [1.0.7] — 2026-08-21

### Modifié
- **Licence : GPL v3 vers Open Software License 3.0 (OSL-3.0).** Le cœur de PrestaShop est publié sous OSL-3.0, licence notoirement incompatible avec la GPL quelle que soit sa version. Un module ne pouvant fonctionner sans le cœur, la combinaison des deux ne peut satisfaire les deux copyleft à la fois, ce qui plaçait quiconque redistribue une boutique dans une situation insoluble. L'OSL-3.0 lève l'ambiguïté, aligne le module sur la licence de l'écosystème, et conserve ce qui comptait : l'obligation d'attribution et le partage des modifications. Les versions déjà publiées restent régies par la licence sous laquelle elles ont été distribuées.

## [1.0.6] — 2026-06-29

### Ajouté

- Courbe des commandes : la période de comparaison s'affiche désormais en pointillé sur le graphique lorsqu'une comparaison (période précédente ou N-1) est sélectionnée. La série précédente est alignée index par index sur la période courante, suit le bascule Commandes / CA, et le tooltip distingue les deux périodes. Une légende explique le trait plein (période actuelle) et le trait pointillé (période de comparaison).
- Répartition par moyen de paiement : choix du type de graphique directement dans l'en-tête du bloc — barres verticales, barres horizontales ou camembert (donut). Le choix est mémorisé par utilisateur (navigateur), indépendamment de la métrique Commandes / CA.
- Section « Relation client » : KPI de la période — Commandes (référence), Demandes SAV (service client natif PrestaShop) avec leur part des commandes, et Rétractations (affiché uniquement si le module Rétractations est installé). Tendances vs période précédente lorsque la comparaison est active.
- Section « Courbe des demandes SAV » : évolution des fils de service client dans le temps, sur le même modèle que la courbe des commandes (granularité automatique + comparaison en pointillé).

### Corrigé

- Connecteur Matomo : la répartition Mobile / Desktop comptait toutes les visites en « Mobile » et affichait Desktop à 0 lorsque l'instance Matomo n'était pas en anglais (le libellé du type d'appareil est traduit par Matomo, ex. « Ordinateur de bureau » en français). La détection se base désormais sur le segment Matomo (`deviceType==desktop`) et le logo, indépendants de la langue, au lieu du libellé traduit.

## [1.0.5] — 2026-06-17

### Ajouté

- Chiffre d'affaires en HT ou TTC : nouveau réglage en tête de configuration (Calcul du chiffre d'affaires). Il bascule l'ensemble du dashboard — KPI, graphiques, carte des pays, répartition par paiement, top produits & catégories, commandes récentes, remboursements et marketplaces — entre les montants HT et TTC réellement enregistrés par PrestaShop (aucun recalcul de TVA). Défaut : TTC (comportement inchangé pour les installations existantes). Réglable par boutique en multi-shop. Un indicateur « CA HT » / « CA TTC » est affiché dans la barre du dashboard. Les marges restent toujours calculées en HT.

### Corrigé

- Écosystème ZM40 : la liste des autres modules pouvait rester limitée à l'ancien feed (3 modules) après la migration vers le feed enrichi. La clé de cache du feed est désormais versionnée, ce qui invalide automatiquement l'ancien cache et affiche la liste complète sans attendre l'expiration.

## [1.0.4] — 2026-06-17

### Corrigé

- Page de configuration (onglet Trafic & visiteurs) : avertissement console « le contrôle de formulaire avec name='COOLSTATS_MATOMO_URL' ne peut recevoir le focus », qui pouvait empêcher la sauvegarde sur certains navigateurs. La validation HTML5 du navigateur s'appliquait à un champ situé dans un onglet masqué. Le champ URL Matomo passe en `type="text"` et le formulaire en `novalidate` (la validation reste assurée côté serveur).

## [1.0.3] — 2026-06-17

### Corrigé

- Compatibilité PrestaShop 9 : le contrôleur d'administration plantait (`UndefinedMethodError` sur `l()`) car PrestaShop 9 a retiré la méthode de traduction legacy des contrôleurs admin. Ajout d'une couche de compatibilité (traducteur Symfony, repli sur la chaîne source).
- Brique ZM40 Common : garde `class_exists` pour éviter une redéclaration de classe quand plusieurs modules ZM40 cohabitent.

## [1.0.2] — 2026-06-14

Première publication open source.

### Open source (GPL v3)
- Module **libre et open source** sous licence **GPL v3** : code source ouvert, auditable, modifiable et redistribuable sans restriction. Aucune clé, aucune limite.

### ZM40 Common (attribution + écosystème)
- **Footer d'attribution** discret (dashboard) + **bloc « libre & open source »** en page de configuration (panel natif, prestations sur devis, liens GitHub / contact / autres modules).
- **Vérification de mise à jour** discrète et *notify-only* via l'API publique GitHub Releases (max 1×/jour, cache, fail-silent).
- **Onglet « Modules ZM40 »** (écosystème) en page de config : cartes des autres modules depuis le feed `zm40.com` (badges « Gratuit · Open source » / « Déjà installé »), masqué si feed indisponible.
- **Interrupteur opt-out global `ZM40_NET_ENABLED`** (activé par défaut) : désactive tout appel réseau. Requêtes **anonymes**, aucune donnée boutique transmise (RGPD-friendly).

### Sélecteur de thème
- Choix du thème visuel directement depuis le header du dashboard (5 thèmes), en complément du bouton clair/sombre.

### Export
- **Export CSV** ajouté sur les tableaux : commandes récentes, marges, paniers abandonnés et paiements (en plus du Top produits déjà existant). Fichier `.csv` (séparateur `;` + BOM UTF-8) ouvrable directement dans Excel.

### Recherche produit (filtre global)
- **Barre de recherche produit** dans le header avec **autocomplete** : nom, référence ou EAN, suggestions avec image, navigation clavier (↑/↓, Entrée, Échap), survol souris, fermeture au clic extérieur, messages d'erreur légers
- Le filtre se déclenche uniquement à la **sélection d'une suggestion ou sur Entrée** (pas à chaque frappe)
- Une fois actif, **tous les blocs orientés commandes** sont scopés aux commandes contenant le produit (KPI, graphiques, marges, paiements, pays, performance, commandes, activité, highlights, clients, objectifs, marketplaces, paiement natif)
- Les **tableaux Top** (produits + catégories) n'affichent que le produit recherché (match direct sur la ligne, pas les co-achats) ; le total période reste la référence (→ le % devient la part du produit)
- Image produit : fallback **cover → 1ʳᵉ image**
- *Non concernés (par nature) : inscriptions clients (basé sur la date de création de compte), paniers abandonnés, trafic*

### Top catégories
- Nouvel **onglet « Catégories »** dans le bloc Top produits (bascule produits ↔ catégories, sélecteur CA/Volume partagé) — Top 10 catégories par catégorie par défaut, avec part du total période

### Retours regroupés par commande
- La popup **« Produits les plus retournés »** est désormais **regroupée par commande** (n° + lien BO, articles d'une même commande affichés ensemble, totaux par commande)
- **Toggle Remboursées / Annulées** (défaut Remboursées)
- Basé sur la **date de transition d'état** (`order_history`), pas la date de création de la commande

### Robustesse
- Détection de **session expirée** sur les appels AJAX → message clair + redirection automatique vers la connexion (au lieu d'injecter la page de login dans le tableau de bord)

### Correctifs
- **Taux de retour** : ne compte désormais que les commandes **remboursées** (état 7) — les **annulations** (état 6) ne sont plus comptabilisées comme retour (cohérence KPI ↔ popup retours).
- **Marges** : état vide reformulé en neutre (le calcul s'active dès que le prix d'achat est renseigné, via PrestaShop ou un outil de gestion) — plus de bouton incitant à saisir les prix d'achat.
- Lisibilité des **suggestions de recherche** sur le thème Aurora (fond opaque au lieu de transparent).

## [1.0.1] — 2026-05-11

### Trafic & visiteurs
- Le tracking natif PrestaShop (statsdata) n'est plus utilisé par défaut (champ `mobile_theme` déprécié, OS lookup obsolète, pas de filtrage bots, pages vues peu fiables) — opt-in explicite désormais
- **Connecteur Matomo** : URL + Token + Site ID par boutique, test de connexion live, support multi-shop natif via `Configuration::get/updateValue` scope-aware
- **Connecteur Google Analytics 4** : auth via Service Account (JWT RS256 signé en PHP natif, pas de dépendance), guide de setup intégré, test de connexion, support multi-shop
- Empty state propre quand aucun provider configuré (cards Matomo / GA4 / Plausible avec badges "Bientôt")
- Bannières contextuelles multi-shop pour configurer Matomo/GA4 par boutique

### Thèmes visuels
- 5 nouveaux thèmes en plus du défaut : **Cozy** (papier pêche), **Aurora** (glass cards + blobs), **Editorial** (papier crème + sérif), **Brutalist** (blocs francs + hard shadow), **Terminal** (phosphor mono)
- Chaque thème supporte les modes light + dark (10 combinaisons)
- Sélecteur dans BO → Apparence
- La palette KPI configurée par l'admin reste prioritaire sur les couleurs par défaut du thème

### Export CSV
- Bouton d'export CSV sur la section **Top produits**
- Respecte les filtres actifs (dates, pays, sort, limit) + configs BO (séparateur, encoding)

### Drill-down KPI
- Étendu aux KPIs panier moyen → tri par montant, articles/panier → tri par nb d'articles, nouveaux clients → 1res commandes
- Overlay accent au survol avec libellé d'action explicite
- Scroll conditionnel : ne se déclenche que si la section commandes est hors viewport, sinon flash visuel

### Multi-shop
- Toutes les configs (palettes, accent, Matomo, GA4, etc.) scopées par boutique via `Configuration::get/updateValue` natif PS
- Bannières d'info/warning dans le BO pour clarifier le contexte boutique courant

### Diagnostic & perf
- Mode debug : badges ⏱ par section (vert/orange/rouge) + tableau récap en bas du dashboard
- Bouton "Créer/vérifier l'index ps_connections" dans BO → Avancé (déplacé hors flow d'install pour éviter les timeouts sur gros volumes)

### Fixes
- Bouton fullscreen : event delegation + Promise gérée + fallback CSS si l'API rejette
- Section pages vues : Aucune donnée affichée proprement quand statsdata n'alimente pas la table
- Install : `ALTER TABLE ps_connections` sorti du flow → install instantané même sur gros sites

---

## [1.0.0] — 2026-05

Première version publique. Module universel adaptatif vente directe / hybride MKP pour PrestaShop 1.7 / 8 / 9+.

### Architecture
- Détection adaptative MKP / vente directe (`CoolStatsContext`)
- Sections déclaratives (manifest `section.json` + `query.php` + `view.tpl`)
- Préférences utilisateur par admin (drag & drop SortableJS + on/off, table `ps_coolstats_section_prefs`)
- Dispatcher AJAX par section avec conservation focus/curseur
- 4 helpers SQL (date range, country join, états, comparaison calendar-aware)
- Interface `CoolStatsTrafficProvider` extensible (V2 : Matomo / GA4 / Plausible)

### Sections livrées
- **KPI** (5 indicateurs avec tendances N-1 vs prev/yoy/none)
- **Objectifs mensuels** (CA + commandes cibles + barres tricolores + projection fin de mois)
- **Customers** (6 stats : total, nouveaux, récurrents, cmd/client, LTV, remboursements)
- **Top products** (toggle Volume/CA)
- **Highlights** (star/watch/pairs)
- **Country map** (SVG monde + ranking + filtre clickable)
- **Charts** (line orders/CA, bar payments)
- **Performance** (modal carriers)
- **Recent orders** (filtrable statut, recherche, tri montant/articles, nouveaux clients)
- **Recent activity** (flux temps réel)
- **Traffic** (provider natif PS + IP exclusion)

### BO de configuration
- 5 onglets : Comportement / Apparence / États / Trafic / Avancé
- Design MG (header gradient + tabs custom + panels), référence CoolCheck
- Matrice de mapping des états (Valid/Cancelled/Shipped/Delivered) avec couleurs PS + count 12 mois
- Diagnostic trafic + wizard de configuration
- Whitelist sections pour l'export PDF

### Drill-down KPI → tableau commandes
- Commandes / CA → liste filtrée
- Panier moyen → tri par montant ↓
- Articles/panier → tri par nb d'articles ↓
- Nouveaux clients → 1res commandes uniquement
- Objectifs CA/commandes → commandes du mois en cours
- Overlay accent au survol avec libellé explicite + scroll conditionnel (uniquement si section hors viewport, sinon flash visuel)
- Chips de filtre actifs avec bouton clear

### Filtres globaux
- Date range (presets calendaires : semaine/mois/trimestre/année avec -1/-2 + custom)
- Pays (via clic sur map ou badge dropdown)
- Comparaison : période précédente / N-1 année / aucune (defaut configurable)
- Calcul N-1 calendar-aware (détecte boundaries année/trimestre/mois)

### Mode présentation
- Fullscreen API natif (cross-browser : standard + webkit + ms)
- Promise gérée avec fallback CSS si refus
- Event delegation pour résister aux re-renders AJAX

### Export PDF
- Bouton dédié dans le header dashboard
- Print natif (`window.print()`) + `@media print` :
  - Forçage thème clair quel que soit le mode actif
  - Header dédié (logo + nom marque + boutique + période + pays filtré + date d'édition)
  - Masquage contrôles (filters, customize, edit bar, drag handles, modals)
  - A4 paysage, page-break-inside avoid sur les sections
- Config BO : whitelist sections incluses dans l'export

### Branding & thème
- Logo configurable (path)
- Nom de marque
- **Palettes harmonieuses** : 6 presets (Indigo/Vert défaut, Ocean, Sunset, Forest, Mono Slate, Magenta) — chacune définit 5 couleurs (accent + 4 KPI catégoriels)
- Override de l'accent via color picker + reset à la couleur de la palette
- Toggle dark/light persisté (localStorage)
- Toutes les couleurs pilotées par CSS vars (`--cs-accent`, `--cs-accent-rgb`, `--cs-kpi-*`, `--cs-kpi-*-rgb`)
- Aucune couleur en dur dans les vues : tout est `var(--cs-...)` ou classes sémantiques

### Auto-refresh
- Intervalle configurable (BO)
- Suspendu en mode édition
- Respecte les filtres URL actifs

### Export CSV
- Séparateur configurable
- Encoding configurable (UTF-8 / Windows-1252)

### Sécurité & qualité
- IPs exclues (BO) pour ne pas polluer les stats de l'admin
- Mode debug optionnel
- Index `idx_coolstats_date_add` ajouté sur `ps_connections` pour perf trafic
- Validation PHP : `max(0,...)` sur valeurs numériques, whitelist sur IDs palette

### Menu PS
- Tab parent **CoolStats** (icône bar_chart) avec 2 enfants :
  - **Dashboard** (icône dashboard) — ouvre lite_display dans nouvel onglet
  - **Configuration** (icône settings)

---

## Notes V1.1 prévues

- Mode présentation : rotation automatique des vues (3 vues prédéfinies, durée configurable, bouton Diaporama distinct)
- Extension du drill-down pattern aux futurs KPI d'alertes (cmd >24h, ruptures, paniers abandonnés)
