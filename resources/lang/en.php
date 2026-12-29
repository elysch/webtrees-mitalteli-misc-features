<?php

declare(strict_types=1);

/**
 * Translations of the strings introduced by this module (en).
 * Loaded by MitalteliMiscFeaturesModule::customTranslations(). Keep this file free of BOM and closing tag.
 */

return [
    'Not available in this version of webtrees.' => 'Not available in this version of webtrees.', // settings.phtml
    'UID links' => 'UID links', // settings.phtml
    'Links to the records for the #UUID# references of the notes' => 'Links to the records for the #UUID# references of the notes', // settings.phtml
    'A #UUID# or #UUID:text# in a note becomes a link to the record that has that UID. In webtrees 2.0 this also decides whether the Markdown of this module (with those links and the line breaks of the option above) replaces the Markdown of webtrees 2.0. Without it webtrees uses its own Markdown.' => 'A #UUID# or #UUID:text# in a note becomes a link to the record that has that UID. In webtrees 2.0 this also decides whether the Markdown of this module (with those links and the line breaks of the option above) replaces the Markdown of webtrees 2.0. Without it webtrees uses its own Markdown.', // settings.phtml
    'More types of union' => 'More types of union', // settings.phtml
    'Besides the types of the list (civil, common-law, cohabitation, registered partnership, religious), the types written here can be chosen for a marriage. One per line: the name, or VALUE = name. The VALUE is what is saved in the GEDCOM (MARR:TYPE); without it the name in capital letters is saved.' => 'Besides the types of the list (civil, common-law, cohabitation, registered partnership, religious), the types written here can be chosen for a marriage. One per line: the name, or VALUE = name. The VALUE is what is saved in the GEDCOM (MARR:TYPE); without it the name in capital letters is saved.', // settings.phtml
    'Unit tests' => 'Unit tests', // settings.phtml
    'The tests check the module with cases that are easy to get wrong. They only read: they change no data.' => 'The tests check the module with cases that are easy to get wrong. They only read: they change no data.', // settings.phtml
    'Show the unit tests' => 'Show the unit tests', // settings.phtml
    'Run all the tests' => 'Run all the tests', // settings.phtml
    'Results' => 'Results', // settings.phtml
    'Passed' => 'Passed', // settings.phtml
    'Failed' => 'Failed', // settings.phtml
    'Error' => 'Error', // settings.phtml
    'Skipped' => 'Skipped', // settings.phtml
    'Run' => 'Run', // settings.phtml
    'Notes' => 'Notes', // settings.phtml
    'Keep the line breaks of the notes' => 'Keep the line breaks of the notes', // settings.phtml
    'webtrees 2.0 shows a line break of a note as a space. With this option it is shown as a line break, as webtrees 2.1 and later always do.' => 'webtrees 2.0 shows a line break of a note as a space. With this option it is shown as a line break, as webtrees 2.1 and later always do.', // settings.phtml
    'Advanced search' => 'Advanced search', // settings.phtml
    'Advanced search with all the options of this module' => 'Advanced search with all the options of this module', // settings.phtml
    'Replaces the advanced search page with the one of this module: burial place, birth and death place across all their events, and the options to compare places. Without it the advanced search of webtrees is used.' => 'Replaces the advanced search page with the one of this module: burial place, birth and death place across all their events, and the options to compare places. Without it the advanced search of webtrees is used.', // settings.phtml
    'Search any text in the place fields' => 'Search any text in the place fields', // settings.phtml
    'Besides the list of places, allow typing any text in the place fields of the advanced search. Without it only the places of the list can be searched.' => 'Besides the list of places, allow typing any text in the place fields of the advanced search. Without it only the places of the list can be searched.', // settings.phtml
    'Use the list of places' => 'Use the list of places', // resources/views*/search-advanced-field.phtml
    'Exact' => 'Exact', // resources/views*/search-advanced-field.phtml
    'Begins with' => 'Begins with', // resources/views*/search-advanced-field.phtml
    'Ends with' => 'Ends with', // resources/views*/search-advanced-field.phtml
    'Contains' => 'Contains', // resources/views*/search-advanced-field.phtml
    'Ignore case and accents' => 'Ignore case and accents', // resources/views*/search-advanced-field.phtml
    'Cohabitation' => 'Cohabitation', // src/Elements/MarriageType.php
    'UID search uses only the first 32 characters. Results may include records with a similar UID prefix.'
        => 'UID search uses only the first 32 characters. Results may include records with a similar UID prefix.', // MitalteliMiscFeaturesModule.php (headContent)
    'Place (%s)' => 'Place (%s)', // resources/views/lists/individuals-table.phtml
    'Adds UID/UUID markdown links, extended birth/death place search, COHABITATION marriage type, and more.' => 'Adds UID/UUID markdown links, extended birth/death place search, COHABITATION marriage type, and more.',
    '<strong>🛑⚠️ Critical Performance Warning (Scalability Limits)</strong><br>' => '<strong>🛑⚠️ Critical Performance Warning (Scalability Limits)</strong><br>',
    '<strong>Severe Slowdowns on Large Trees (UID / _UID Searches)</strong><br>' => '<strong>Severe Slowdowns on Large Trees (UID / _UID Searches)</strong><br>',
    'Webtrees lacks database indexes on UID and _UID fields. Because of how the current database architecture is structured, there is no way to add manual indexes to mitigate the underlying performance bottleneck. You can disable this feature in the module settings.' =>
        'Webtrees lacks database indexes on UID and _UID fields. Because of how the current database architecture is structured, there is no way to add manual indexes to mitigate the underlying performance bottleneck. You can disable this feature in the module settings.'
];
