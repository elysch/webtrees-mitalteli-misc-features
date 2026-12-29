<?php

declare(strict_types=1);

/**
 * Translations of the strings introduced by this module (fr).
 * Loaded by MitalteliMiscFeaturesModule::customTranslations(). Keep this file free of BOM and closing tag.
 */

return [
    'Not available in this version of webtrees.' => 'Non disponible dans cette version de webtrees.', // settings.phtml
    'UID links' => 'Liens UID', // settings.phtml
    'Links to the records for the #UUID# references of the notes' => 'Liens vers les enregistrements pour les références #UUID# des notes', // settings.phtml
    'A #UUID# or #UUID:text# in a note becomes a link to the record that has that UID. In webtrees 2.0 this also decides whether the Markdown of this module (with those links and the line breaks of the option above) replaces the Markdown of webtrees 2.0. Without it webtrees uses its own Markdown.' => 'Un #UUID# ou #UUID:texte# dans une note devient un lien vers l\'enregistrement qui a cet UID. Dans webtrees 2.0, cela décide aussi si le Markdown de ce module (avec ces liens et les sauts de ligne de l\'option précédente) remplace le Markdown de webtrees 2.0. Sans elle webtrees utilise son propre Markdown.', // settings.phtml
    'More types of union' => 'Autres types d\'union', // settings.phtml
    'Besides the types of the list (civil, common-law, cohabitation, registered partnership, religious), the types written here can be chosen for a marriage. One per line: the name, or VALUE = name. The VALUE is what is saved in the GEDCOM (MARR:TYPE); without it the name in capital letters is saved.' => 'En plus des types de la liste (civil, union libre, cohabitation, partenariat enregistré, religieux), les types écrits ici peuvent être choisis pour un mariage. Un par ligne : le nom, ou VALEUR = nom. La VALEUR est ce qui est enregistré dans le GEDCOM (MARR:TYPE) ; sans elle le nom en majuscules est enregistré.', // settings.phtml
    'Unit tests' => 'Tests unitaires', // settings.phtml
    'The tests check the module with cases that are easy to get wrong. They only read: they change no data.' => 'Les tests vérifient le module avec des cas faciles à mal traiter. Ils ne font que lire : ils ne modifient aucune donnée.', // settings.phtml
    'Show the unit tests' => 'Afficher les tests unitaires', // settings.phtml
    'Run all the tests' => 'Exécuter tous les tests', // settings.phtml
    'Results' => 'Résultats', // settings.phtml
    'Passed' => 'Réussi', // settings.phtml
    'Failed' => 'Échec', // settings.phtml
    'Error' => 'Erreur', // settings.phtml
    'Skipped' => 'Ignoré', // settings.phtml
    'Run' => 'Exécuter', // settings.phtml
    'Notes' => 'Notes', // settings.phtml
    'Keep the line breaks of the notes' => 'Conserver les sauts de ligne des notes', // settings.phtml
    'webtrees 2.0 shows a line break of a note as a space. With this option it is shown as a line break, as webtrees 2.1 and later always do.' => 'webtrees 2.0 affiche un saut de ligne d\'une note comme une espace. Avec cette option il est affiché comme un saut de ligne, comme le font toujours webtrees 2.1 et les versions suivantes.', // settings.phtml
    'Advanced search' => 'Recherche avancée', // settings.phtml
    'Advanced search with all the options of this module' => 'Recherche avancée avec toutes les options de ce module', // settings.phtml
    'Replaces the advanced search page with the one of this module: burial place, birth and death place across all their events, and the options to compare places. Without it the advanced search of webtrees is used.' => 'Remplace la page de recherche avancée par celle de ce module : lieu d\'inhumation, lieu de naissance et de décès sur tous leurs événements, et les options de comparaison des lieux. Sans elle, la recherche avancée de webtrees est utilisée.', // settings.phtml
    'Search any text in the place fields' => 'Rechercher n\'importe quel texte dans les champs de lieu', // settings.phtml
    'Besides the list of places, allow typing any text in the place fields of the advanced search. Without it only the places of the list can be searched.' => 'En plus de la liste des lieux, permet de saisir n\'importe quel texte dans les champs de lieu de la recherche avancée. Sans cette option, seuls les lieux de la liste peuvent être recherchés.', // settings.phtml
    'Use the list of places' => 'Utiliser la liste des lieux', // resources/views*/search-advanced-field.phtml
    'Exact' => 'Exacte', // resources/views*/search-advanced-field.phtml
    'Begins with' => 'Commence par', // resources/views*/search-advanced-field.phtml
    'Ends with' => 'Se termine par', // resources/views*/search-advanced-field.phtml
    'Contains' => 'Contient', // resources/views*/search-advanced-field.phtml
    'Ignore case and accents' => 'Ignorer la casse et les accents', // resources/views*/search-advanced-field.phtml
    'Cohabitation' => 'Concubinage', // src/Elements/MarriageType.php
    'UID search uses only the first 32 characters. Results may include records with a similar UID prefix.' => 'La recherche par UID n\'utilise que les 32 premiers caractères. Les résultats peuvent inclure des enregistrements avec un préfixe d\'UID similaire.', // MitalteliMiscFeaturesModule.php (headContent)
    'Place (%s)' => 'Lieu (%s)', // resources/views/lists/individuals-table.phtml
    'Adds UID/UUID markdown links, extended birth/death place search, COHABITATION marriage type, and more.' => 'Ajoute des liens Markdown UID/UUID, une recherche étendue des lieux de naissance/décès, le type de mariage COHABITATION, et plus encore.',
    '<strong>🛑⚠️ Critical Performance Warning (Scalability Limits)</strong><br>' => '<strong>🛑⚠️ Avertissement critique de performance (limites d’évolutivité)</strong><br>',
    '<strong>Severe Slowdowns on Large Trees (UID / _UID Searches)</strong><br>' => '<strong>Ralentissements importants sur les grands arbres (recherches UID / _UID)</strong><br>',
    'Webtrees lacks database indexes on UID and _UID fields. Because of how the current database architecture is structured, there is no way to add manual indexes to mitigate the underlying performance bottleneck. You can disable this feature in the module settings.' =>
        'Webtrees ne dispose pas d’index de base de données sur les champs UID et _UID. En raison de la structure actuelle de l’architecture de la base de données, il n’est pas possible d’ajouter des index manuels pour atténuer ce goulot d’étranglement. Vous pouvez désactiver cette fonctionnalité dans les paramètres du module.',
];
