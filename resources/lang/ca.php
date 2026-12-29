<?php

declare(strict_types=1);

/**
 * Translations of the strings introduced by this module (ca).
 * Loaded by MitalteliMiscFeaturesModule::customTranslations(). Keep this file free of BOM and closing tag.
 */

return [
    'Not available in this version of webtrees.' => 'No disponible en aquesta versió de webtrees.', // settings.phtml
    'UID links' => 'Enllaços UID', // settings.phtml
    'Links to the records for the #UUID# references of the notes' => 'Enllaços als registres per a les referències #UUID# de les notes', // settings.phtml
    'A #UUID# or #UUID:text# in a note becomes a link to the record that has that UID. In webtrees 2.0 this also decides whether the Markdown of this module (with those links and the line breaks of the option above) replaces the Markdown of webtrees 2.0. Without it webtrees uses its own Markdown.' => 'Un #UUID# o #UUID:text# en una nota es converteix en un enllaç al registre que té aquest UID. A webtrees 2.0 això també decideix si el Markdown d\'aquest mòdul (amb aquests enllaços i els salts de línia de l\'opció anterior) substitueix el Markdown de webtrees 2.0. Sense ella webtrees usa el seu propi Markdown.', // settings.phtml
    'More types of union' => 'Més tipus d\'unió', // settings.phtml
    'Besides the types of the list (civil, common-law, cohabitation, registered partnership, religious), the types written here can be chosen for a marriage. One per line: the name, or VALUE = name. The VALUE is what is saved in the GEDCOM (MARR:TYPE); without it the name in capital letters is saved.' => 'A més dels tipus de la llista (civil, de fet, convivència, parella registrada, religiós), els tipus escrits aquí es poden triar per a un matrimoni. Un per línia: el nom, o VALOR = nom. El VALOR és el que es desa al GEDCOM (MARR:TYPE); sense ell es desa el nom en majúscules.', // settings.phtml
    'Unit tests' => 'Proves unitàries', // settings.phtml
    'The tests check the module with cases that are easy to get wrong. They only read: they change no data.' => 'Les proves revisen el mòdul amb casos fàcils d\'equivocar. Només llegeixen: no canvien cap dada.', // settings.phtml
    'Show the unit tests' => 'Mostra les proves unitàries', // settings.phtml
    'Run all the tests' => 'Executa totes les proves', // settings.phtml
    'Results' => 'Resultats', // settings.phtml
    'Passed' => 'Correcta', // settings.phtml
    'Failed' => 'Fallida', // settings.phtml
    'Error' => 'Error', // settings.phtml
    'Skipped' => 'Omesa', // settings.phtml
    'Run' => 'Executa', // settings.phtml
    'Notes' => 'Notes', // settings.phtml
    'Keep the line breaks of the notes' => 'Respecta els salts de línia de les notes', // settings.phtml
    'webtrees 2.0 shows a line break of a note as a space. With this option it is shown as a line break, as webtrees 2.1 and later always do.' => 'webtrees 2.0 mostra un salt de línia d\'una nota com un espai. Amb aquesta opció es mostra com a salt de línia, com sempre fan webtrees 2.1 i posteriors.', // settings.phtml
    'Advanced search' => 'Cerca avançada', // settings.phtml
    'Advanced search with all the options of this module' => 'Cerca avançada amb totes les opcions d\'aquest mòdul', // settings.phtml
    'Replaces the advanced search page with the one of this module: burial place, birth and death place across all their events, and the options to compare places. Without it the advanced search of webtrees is used.' => 'Substitueix la pàgina de cerca avançada per la d\'aquest mòdul: lloc d\'enterrament, lloc de naixement i de defunció en tots els seus esdeveniments, i les opcions per comparar llocs. Sense ella s\'usa la cerca avançada de webtrees.', // settings.phtml
    'Search any text in the place fields' => 'Cerca qualsevol text als camps de lloc', // settings.phtml
    'Besides the list of places, allow typing any text in the place fields of the advanced search. Without it only the places of the list can be searched.' => 'A més de la llista de llocs, permet escriure qualsevol text als camps de lloc de la cerca avançada. Sense aquesta opció només es poden cercar els llocs de la llista.', // settings.phtml
    'Use the list of places' => 'Utilitza la llista de llocs', // resources/views*/search-advanced-field.phtml
    'Exact' => 'Exacta', // resources/views*/search-advanced-field.phtml
    'Begins with' => 'Comença per', // resources/views*/search-advanced-field.phtml
    'Ends with' => 'Acaba en', // resources/views*/search-advanced-field.phtml
    'Contains' => 'Conté', // resources/views*/search-advanced-field.phtml
    'Ignore case and accents' => 'Ignora majúscules, minúscules i accents', // resources/views*/search-advanced-field.phtml
    'Cohabitation' => 'Cohabitació', // src/Elements/MarriageType.php
    'UID search uses only the first 32 characters. Results may include records with a similar UID prefix.' => 'La cerca per UID només utilitza els primers 32 caràcters. Els resultats poden incloure registres amb un prefix d\'UID similar.', // MitalteliMiscFeaturesModule.php (headContent)
    'Place (%s)' => 'Lloc (%s)', // resources/views/lists/individuals-table.phtml
    'Adds UID/UUID markdown links, extended birth/death place search, COHABITATION marriage type, and more.' => 'Afegeix enllaços Markdown d’UID/UUID, cerca ampliada de llocs de naixement/defunció, tipus de matrimoni COHABITATION i més.',
    '<strong>🛑⚠️ Critical Performance Warning (Scalability Limits)</strong><br>' => '<strong>🛑⚠️ Avís crític de rendiment (límits d’escalabilitat)</strong><br>',
    '<strong>Severe Slowdowns on Large Trees (UID / _UID Searches)</strong><br>' => '<strong>Alentiments greus en arbres grans (cerques d’UID / _UID)</strong><br>',
    'Webtrees lacks database indexes on UID and _UID fields. Because of how the current database architecture is structured, there is no way to add manual indexes to mitigate the underlying performance bottleneck. You can disable this feature in the module settings.' =>
        'Webtrees no disposa d’índexs de base de dades als camps UID i _UID. A causa de com està estructurada l’arquitectura actual de la base de dades, no hi ha manera d’afegir índexs manuals per mitigar aquest coll d’ampolla de rendiment. Pots desactivar aquesta funció a la configuració del mòdul.',
];
