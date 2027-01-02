<?php
/**
 * Textes français. Les textes du code sont en anglais, la langue de départ des
 * traductions de WordPress.org : sur un site (ou pour un utilisateur) en
 * français, ils sont remplacés par ceux du dictionnaire ci-dessous. Une
 * traduction déjà fournie par WordPress ou une extension de traduction reste
 * prioritaire.
 *
 * À compléter à chaque nouveau texte : tests/test-i18n.php échoue s'il en manque un.
 *
 * @package SaitoCalendarEvent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * La langue affichée est-elle le français ? Dans l'administration, c'est celle du
 * profil de l'utilisateur ; sur le site, celle du site (WPML et Polylang compris).
 *
 * @return bool
 */
function saito_ce_is_french() {
	return 0 === strpos( determine_locale(), 'fr' );
}

add_filter( 'gettext', 'saito_ce_translate', 10, 3 );
/**
 * Traduit un texte du plugin.
 *
 * @param string $translation Traduction trouvée par WordPress, ou texte d'origine.
 * @param string $text        Texte d'origine.
 * @param string $domain      Text domain.
 * @return string
 */
function saito_ce_translate( $translation, $text, $domain ) {
	if ( 'saito-calendar-event' !== $domain || $translation !== $text || ! saito_ce_is_french() ) {
		return $translation;
	}
	$dictionary = saito_ce_dictionary_fr();
	return isset( $dictionary[ $text ] ) ? $dictionary[ $text ] : $translation;
}

add_filter( 'ngettext', 'saito_ce_translate_plural', 10, 5 );
/**
 * Traduit un texte au singulier ou au pluriel. En français, 0 et 1 sont au
 * singulier ; dans les autres langues, WordPress a déjà choisi la bonne forme.
 *
 * @param string $translation Traduction trouvée par WordPress, ou texte d'origine.
 * @param string $single      Singulier d'origine.
 * @param string $plural      Pluriel d'origine.
 * @param int    $number      Nombre.
 * @param string $domain      Text domain.
 * @return string
 */
function saito_ce_translate_plural( $translation, $single, $plural, $number, $domain ) {
	if ( 'saito-calendar-event' !== $domain || ! in_array( $translation, array( $single, $plural ), true ) || ! saito_ce_is_french() ) {
		return $translation;
	}
	$text = abs( (int) $number ) < 2 ? $single : $plural;
	return saito_ce_translate( $text, $text, $domain );
}

/**
 * Donne ses textes français à un script qui utilise wp.i18n.
 *
 * @param string $handle Script déjà enregistré, dépendant de wp-i18n.
 */
function saito_ce_translate_script( $handle ) {
	// Un fichier de traduction de WordPress reste prioritaire.
	if ( ! saito_ce_is_french() || load_script_textdomain( $handle, 'saito-calendar-event' ) ) {
		return;
	}
	$dictionary = saito_ce_dictionary_fr();
	$data       = array(
		'' => array(
			'domain'       => 'saito-calendar-event',
			'lang'         => 'fr',
			'plural_forms' => 'nplurals=2; plural=(n > 1);',
		),
	);
	foreach ( saito_ce_script_strings() as $single => $plural ) {
		$data[ $single ] = array( $dictionary[ $single ] );
		if ( '' !== $plural ) {
			$data[ $single ][] = $dictionary[ $plural ];
		}
	}
	wp_add_inline_script( $handle, 'wp.i18n.setLocaleData( ' . wp_json_encode( $data, JSON_HEX_TAG ) . ', "saito-calendar-event" );', 'before' );
}

/**
 * Textes utilisés par les scripts.
 *
 * @return array<string,string> Texte (ou singulier) => pluriel, vide s'il n'y en a pas.
 */
function saito_ce_script_strings() {
	return array(
		'— Choose a calendar —' => '',
		'Door calendar' => '',
		'Displays a calendar with doors to unlock (advent calendar, etc.) configured in Calendars.' => '',
		'Calendar' => '',
		'Calendar to display' => '',
		'Choose a calendar in the block settings.' => '',
		'Unlock date already passed: coupon code locked.' => '',
		'No date' => '',
		'Content of doors %1$s and %2$s swapped. Remember to save.' => '',
		'Delete door %s? This cannot be undone once the calendar is saved.' => '',
		'Delete this door? This cannot be undone once the calendar is saved.' => '',
		'Choose a .json file first.' => '',
		'Invalid JSON file.' => '',
		'This file does not contain a valid calendar ("cases" field missing).' => '',
		'%d door(s) imported. Remember to click "Publish"/"Update" to save.' => '',
		'%d doors have a coupon code but no unlock date: they will never be offered to visitors. Save anyway?' => '',
		'One door has a coupon code but no unlock date: it will never be offered to visitors. Save anyway?' => '',
	);
}

/**
 * Dictionnaire anglais => français.
 *
 * @return array<string,string>
 */
function saito_ce_dictionary_fr() {
	return array(
		'Today' => 'Aujourd’hui',
		'Valid' => 'Valide',
		'Expired' => 'Expiré',
		'Used up' => 'Épuisé',
		'expires on %s' => 'expire le %s',
		'no expiry date' => 'sans date d’expiration',
		'No WooCommerce coupon matches. Check that it has been created and published in Marketing → Coupons.' => 'Aucun code WooCommerce ne correspond. Vérifiez qu’il est créé et publié dans Marketing → Codes promo.',
		'%d WooCommerce coupon(s)' => '%d code(s) WooCommerce',
		'Type at least 2 letters of the product name…' => 'Tapez au moins 2 lettres du nom du produit…',
		'Searching…' => 'Recherche…',
		'No products found.' => 'Aucun produit trouvé.',
		'In stock' => 'En stock',
		'Out of stock' => 'Rupture',
		'This code does not exist in WooCommerce (or is not published): the "Add the discount" button will fail.' => 'Ce code n’existe pas dans WooCommerce (ou n’est pas publié) : le bouton « Ajouter la réduction » échouera.',
		'This code expired in WooCommerce on %s.' => 'Ce code a expiré dans WooCommerce le %s.',
		'This code expires on %s in WooCommerce, before the door\'s unlock date.' => 'Ce code expire le %s dans WooCommerce, avant la date de déblocage de la case.',
		'This code has reached its usage limit in WooCommerce.' => 'Ce code a atteint sa limite d’utilisation dans WooCommerce.',
		'Code found in WooCommerce.' => 'Code trouvé dans WooCommerce.',
		'Calendar' => 'Calendrier',
		'Doors' => 'Cases',
		'Appearance' => 'Apparence',
		'Texts' => 'Textes',
		'Schedule' => 'Programmation',
		'Usage' => 'Utilisation',
		'Not visible to visitors yet.' => 'Pas encore visible par les visiteurs.',
		'Visible to visitors (if the calendar is published and placed on a page).' => 'Visible par les visiteurs (si le calendrier est publié et placé sur une page).',
		'No longer visible to visitors: display period ended.' => 'Plus visible par les visiteurs : période d’affichage terminée.',
		'Today:' => 'Aujourd’hui :',
		'(based on the saved dates)' => '(selon les dates enregistrées)',
		'Display from' => 'Afficher à partir du',
		'Empty = visible as soon as it is published.' => 'Vide = visible dès la publication.',
		'Until (inclusive)' => 'Jusqu’au (inclus)',
		'Empty = visible with no end date.' => 'Vide = visible sans limite de fin.',
		'Message before the start' => 'Message avant le début',
		'The advent calendar opens its doors on %s, see you soon!' => 'Le calendrier de l’Avent ouvre ses portes le %s, à très vite !',
		'Displayed instead of the calendar before it opens. %s is replaced with the start date. Empty = nothing is displayed.' => 'Affiché à la place du calendrier avant son ouverture. %s est remplacé par la date de début. Vide = rien n’est affiché.',
		'Message after the end' => 'Message après la fin',
		'The calendar is over, thanks for playing! See you next year.' => 'Le calendrier est terminé, merci d’avoir joué ! Rendez-vous l’année prochaine.',
		'Displayed instead of the calendar once the period is over. %s is replaced with the end date. Empty = nothing is displayed.' => 'Affiché à la place du calendrier une fois la période terminée. %s est remplacé par la date de fin. Vide = rien n’est affiché.',
		'As an editor, you always see the calendar on the site, with a banner reminding you if it is hidden from visitors.' => 'En tant qu’éditeur, vous voyez toujours le calendrier sur le site, avec un bandeau qui rappelle s’il est masqué aux visiteurs.',
		'Base visual style' => 'Habillage visuel de base',
		'Christmas (red and green)' => 'Noël (rouge et vert)',
		'Neutral' => 'Neutre',
		'Editorial (flat colors, serif typography, doors of varying sizes)' => 'Éditorial (aplats, typographie à empattements, cases de tailles variées)',
		'Sparkles (coral red and gold, mosaic doors)' => 'Étincelles (rouge corail et or, portes en mosaïque)',
		'Blue and silver floral (mosaic doors)' => 'Floral bleu et argent (portes en mosaïque)',
		'White and gold floral (mosaic doors)' => 'Floral blanc et or (portes en mosaïque)',
		'Floral duo: blue and silver, white and gold doors (mosaic)' => 'Floral duo : portes bleu et argent, blanc et or (mosaïque)',
		'Display a header above the grid' => 'Afficher un en-tête au-dessus de la grille',
		'Mosaic styles only. The header uses the calendar title; uncheck if the page already displays a title.' => 'Habillages en mosaïque uniquement. L’en-tête reprend le titre du calendrier ; décochez si la page affiche déjà un titre.',
		'Header subtitle (optional)' => 'Sous-titre de l’en-tête (optionnel)',
		'Advent calendar' => 'Calendrier de l’Avent',
		'The fields below are optional and override the base style when filled in. Leave empty to keep the default colors of the chosen style.' => 'Les champs ci-dessous sont optionnels et remplacent l’habillage de base quand ils sont renseignés. Laissez vide pour garder les couleurs par défaut de l’habillage choisi.',
		'Door color' => 'Couleur des cases',
		'Opened door color' => 'Couleur des cases ouvertes',
		'Grid background color' => 'Couleur de fond de la grille',
		'Door text color' => 'Couleur du texte des cases',
		'Corner radius (px)' => 'Arrondi des coins (px)',
		'Door border (CSS)' => 'Bordure des cases (CSS)',
		'E.g. 2px solid #ffffff' => 'Ex. : 2px solid #ffffff',
		'Preview' => 'Aperçu',
		'Preview based on the doors already saved (locked / can be opened today / expired, depending on today\'s date; a door can only be opened on its exact unlock day). The style and colors update live; an added or removed door must be saved first to appear here.' => 'Aperçu basé sur les cases déjà enregistrées (verrouillée / ouvrable aujourd’hui / expirée, selon la date du jour — une case n’est ouvrable que le jour exact de son déblocage). L’habillage et les couleurs se mettent à jour en direct ; un ajout/retrait de case doit d’abord être enregistré pour apparaître ici.',
		'No doors saved yet: generic example above. The style and colors update live as you change the settings.' => 'Aucune case enregistrée pour le moment : exemple générique ci-dessus. L’habillage et les couleurs se mettent à jour en direct pendant que vous modifiez les réglages.',
		'Message displayed on a door that cannot be opened yet' => 'Message affiché sur une case pas encore ouvrable',
		'This door cannot be opened yet. Come back on %s!' => 'Cette case n’est pas encore ouvrable. Reviens le %s !',
		'Leave empty to keep the default message. The %s placeholder will be replaced with the unlock date (e.g. September 20, 2026); without this placeholder, the date is added at the end of the message.' => 'Laissez vide pour garder le message par défaut. Le marqueur %s sera remplacé par la date de déblocage (ex. 20 septembre 2026) ; sans ce marqueur, la date est ajoutée à la fin du message.',
		'Custom texts (optional)' => 'Textes personnalisés (optionnel)',
		'Leave a field empty to keep the corresponding default text.' => 'Laissez un champ vide pour garder le texte par défaut correspondant.',
		'"Add to cart" button' => 'Bouton "Ajouter au panier"',
		'Add the discount to my cart' => 'Ajouter la réduction à mon panier',
		'Button while adding' => 'Bouton pendant l’ajout',
		'Adding…' => 'Ajout en cours…',
		'Button after a successful add' => 'Bouton après ajout réussi',
		'Code added ✓' => 'Code ajouté ✓',
		'Success message' => 'Message de succès',
		'Code added to your cart!' => 'Code ajouté à ton panier !',
		'Generic error message' => 'Message d’erreur générique',
		'An error occurred, please try again.' => 'Une erreur est survenue, réessaie.',
		'Message if a door\'s date has passed' => 'Message si la date d’une case est passée',
		'This offer is no longer available: the date has passed.' => 'Cette offre n’est plus disponible : la date est passée.',
		'A door can only be opened on its exact unlock day: after that day, clicking it displays this message in a modal instead of opening it. Also used as the error message if a visitor still tries to add the coupon code of a door already viewed (local cache).' => 'Une case n’est ouvrable que le jour exact de son déblocage : passé ce jour, cliquer dessus affiche ce message dans une modale au lieu de l’ouvrir. Sert aussi de message d’erreur si un visiteur tente malgré tout d’ajouter le code promo d’une case déjà revue (cache local).',
		'Marker on today\'s door' => 'Repère sur la case du jour',
		'Last day!' => 'Dernier jour !',
		'Displayed on today\'s door as a reminder that its offer expires at midnight. Keep this text short: the door is a small square.' => 'Affiché sur la case du jour pour rappeler que son offre expire à minuit. Gardez ce texte court : la case est un petit carré.',
		'Badge on today\'s door' => 'Badge de la case du jour',
		'Small label at the top of today\'s door. One or two words.' => 'Petite étiquette en haut de la case du jour. Un ou deux mots.',
		'Shortcode to paste on a page:' => 'Shortcode à coller sur une page :',
		'Or insert the "Door calendar" block and choose this calendar in its settings.' => 'Ou insérez le bloc « Calendrier à cases » et choisissez ce calendrier dans son réglage.',
		'%d door saved on this published version.' => '%d case enregistrée sur cette version publiée.',
		'%d doors saved on this published version.' => '%d cases enregistrées sur cette version publiée.',
		'No doors saved yet: fill in the doors alongside, then click "Publish"/"Update", otherwise nothing will be displayed on the site.' => 'Aucune case enregistrée pour le moment : renseignez les cases ci-contre puis cliquez sur « Publier »/« Mettre à jour », sinon rien ne s’affichera sur le site.',
		'%d door opening in total (all visitors combined).' => '%d ouverture de case au total (tous visiteurs confondus).',
		'%d door openings in total (all visitors combined).' => '%d ouvertures de case au total (tous visiteurs confondus).',
		'Export this calendar (JSON)' => 'Exporter ce calendrier (JSON)',
		'File to import' => 'Fichier à importer',
		'Import' => 'Importer',
		'Replaces all the doors with those from the imported file. Remember to save afterwards.' => 'Remplace toutes les cases par celles du fichier importé. Pensez à enregistrer ensuite.',
		'Duplicate this calendar' => 'Dupliquer ce calendrier',
		'(handy for reusing a calendar from one year to the next)' => '(pratique pour réutiliser un calendrier d’une année sur l’autre)',
		'Action not allowed.' => 'Action non autorisée.',
		'Calendar not found.' => 'Calendrier introuvable.',
		'%s (copy)' => '%s (copie)',
		'One door per day. Click a door to fill in its unlock date, coupon code, etc. Visitors can only reveal the door from its date onwards (checked on the server). The coupon code must already exist in WooCommerce: this plugin only applies it to the cart on click.' => 'Une case par jour. Cliquez sur une case pour renseigner sa date de déblocage, son code promo, etc. La case n’est révélable par les visiteurs qu’à partir de sa date (vérifié côté serveur). Le code promo doit déjà exister dans WooCommerce : ce plugin se contente de l’appliquer au panier au clic.',
		'Tip: drag one door onto another to swap their contents (coupon code, product, texts, image). Days and dates stay in place. Doors whose date has passed cannot be moved.' => 'Astuce : glissez une case sur une autre pour échanger leur contenu (code promo, produit, textes, image). Les jours et les dates restent à leur place. Les cases dont la date est passée ne se déplacent pas.',
		'+ Add a door' => '+ Ajouter une case',
		'No date' => 'Pas de date',
		'Day passed' => 'Expirée',
		'Missing date' => 'Date manquante',
		'Door settings' => 'Réglages de la case',
		'Close' => 'Fermer',
		'Day' => 'Jour',
		'Unlock date' => 'Date de déblocage',
		'Coupon code' => 'Code promo',
		'Unlock date already passed: code locked to avoid breaking a code customers may have already seen.' => 'Date de déblocage déjà passée : code verrouillé pour éviter de casser un code peut-être déjà vu par des client·e·s.',
		'Linked product' => 'Produit lié',
		'Search for a product by name or SKU…' => 'Rechercher un produit par son nom ou sa référence…',
		'#%d (not found)' => '#%d (introuvable)',
		'Product ID' => 'ID produit',
		'Optional: displayed in the modal instead of the raw code.' => 'Optionnel : affiché dans la modale à la place du code brut.',
		'Headline (revealed)' => 'Accroche (révélée)',
		'Description' => 'Description',
		'Image' => 'Image',
		'Choose' => 'Choisir',
		'Done' => 'Terminé',
		'Delete this door' => 'Supprimer cette case',
		'Saito Calendar Event: this calendar has no saved doors (visible only to you, as an editor).' => 'Saito Calendar Event : ce calendrier n’a aucune case enregistrée (visible par vous uniquement, en tant qu’éditeur).',
		'Edit calendar' => 'Modifier le calendrier',
		'This calendar is not visible to visitors yet: it will be displayed from %s. You can see it because you can edit it.' => 'Ce calendrier n’est pas encore visible par les visiteurs : il s’affichera à partir du %s. Vous le voyez car vous pouvez le modifier.',
		'This calendar is no longer visible to visitors since the end of its display period (%s). You can see it because you can edit it.' => 'Ce calendrier n’est plus visible par les visiteurs depuis la fin de sa période d’affichage (%s). Vous le voyez car vous pouvez le modifier.',
		'Edit schedule' => 'Modifier la programmation',
		'Door %d' => 'Case %d',
		'Today\'s reward' => 'Récompense du jour',
		'Copy' => 'Copier',
		'Copied!' => 'Copié !',
		'Copy the coupon code' => 'Copier le code promo',
		'%1$s / %2$s doors opened' => '%1$s / %2$s cases ouvertes',
		'D-%s' => 'J-%s',
		'This calendar is not available at the moment.' => 'Ce calendrier n’est pas disponible pour le moment.',
		'Door not found.' => 'Case introuvable.',
		'Too many attempts, please try again in a minute.' => 'Trop de tentatives, réessaie dans une minute.',
		'No coupon code is linked to this door.' => 'Aucun code promo associé à cette case.',
		'WooCommerce is required to apply this code.' => 'WooCommerce est requis pour appliquer ce code.',
		'Cart unavailable at the moment.' => 'Panier indisponible pour le moment.',
		'This code is already applied to your cart.' => 'Ce code est déjà appliqué à ton panier.',
		'This code could not be applied.' => 'Ce code n’a pas pu être appliqué.',
		'Calendars' => 'Calendriers',
		'Add a calendar' => 'Ajouter un calendrier',
		'No calendars found.' => 'Aucun calendrier trouvé.',
		'WooCommerce is not active: doors reveal their text and image, but coupon codes and linked products are not available.' => 'WooCommerce n’est pas actif : les cases révèlent leur texte et leur image, mais les codes promo et les produits liés ne sont pas disponibles.',
		'— Choose a calendar —' => '— Choisir un calendrier —',
		'Door calendar' => 'Calendrier à cases',
		'Displays a calendar with doors to unlock (advent calendar, etc.) configured in Calendars.' => 'Affiche un calendrier de cases déblocables (calendrier de l’Avent, etc.) configuré dans Calendriers.',
		'Calendar to display' => 'Calendrier à afficher',
		'Choose a calendar in the block settings.' => 'Choisis un calendrier dans les réglages du bloc.',
		'Unlock date already passed: coupon code locked.' => 'Date de déblocage déjà passée : code promo verrouillé.',
		'Content of doors %1$s and %2$s swapped. Remember to save.' => 'Contenu des cases %1$s et %2$s échangé. Pensez à enregistrer.',
		'Delete door %s? This cannot be undone once the calendar is saved.' => 'Supprimer la case %s ? Cette action est irréversible une fois le calendrier enregistré.',
		'Delete this door? This cannot be undone once the calendar is saved.' => 'Supprimer cette case ? Cette action est irréversible une fois le calendrier enregistré.',
		'Choose a .json file first.' => 'Choisis d’abord un fichier .json.',
		'Invalid JSON file.' => 'Fichier JSON invalide.',
		'This file does not contain a valid calendar ("cases" field missing).' => 'Ce fichier ne contient pas de calendrier valide (champ "cases" manquant).',
		'%d door(s) imported. Remember to click "Publish"/"Update" to save.' => '%d case(s) importée(s). Pense à cliquer sur "Publier"/"Mettre à jour" pour enregistrer.',
		'%d doors have a coupon code but no unlock date: they will never be offered to visitors. Save anyway?' => '%d cases ont un code promo renseigné mais aucune date de déblocage : elles ne seront jamais proposées aux visiteurs. Enregistrer malgré tout ?',
		'One door has a coupon code but no unlock date: it will never be offered to visitors. Save anyway?' => 'Une case a un code promo renseigné mais aucune date de déblocage : elle ne sera jamais proposée aux visiteurs. Enregistrer malgré tout ?',
		'10% off the whole site' => '-10% sur tout le site',
		'Calendars with doors that unlock by date (Advent calendar, event countdown…): each door reveals a text, an image, a product and, with WooCommerce, a coupon code that can be added to the cart.' => 'Calendriers à cases déblocables par date (calendrier de l\'Avent, compte à rebours d\'un événement…) : chaque case révèle un texte, une image, un produit et, avec WooCommerce, un code promo ajoutable au panier.',
	);
}
