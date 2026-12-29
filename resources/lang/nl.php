<?php

declare(strict_types=1);

/**
 * Translations of the strings introduced by this module (nl).
 * Loaded by MitalteliMiscFeaturesModule::customTranslations(). Keep this file free of BOM and closing tag.
 */

return [
    'Not available in this version of webtrees.' => 'Niet beschikbaar in deze versie van webtrees.', // settings.phtml
    'UID links' => 'UID-links', // settings.phtml
    'Links to the records for the #UUID# references of the notes' => 'Links naar de records voor de #UUID#-verwijzingen in de notities', // settings.phtml
    'A #UUID# or #UUID:text# in a note becomes a link to the record that has that UID. In webtrees 2.0 this also decides whether the Markdown of this module (with those links and the line breaks of the option above) replaces the Markdown of webtrees 2.0. Without it webtrees uses its own Markdown.' => 'Een #UUID# of #UUID:tekst# in een notitie wordt een link naar het record met die UID. In webtrees 2.0 bepaalt dit ook of de Markdown van deze module (met die links en de regeleinden van de optie hierboven) de Markdown van webtrees 2.0 vervangt. Zonder deze optie gebruikt webtrees zijn eigen Markdown.', // settings.phtml
    'More types of union' => 'Meer soorten verbintenis', // settings.phtml
    'Besides the types of the list (civil, common-law, cohabitation, registered partnership, religious), the types written here can be chosen for a marriage. One per line: the name, or VALUE = name. The VALUE is what is saved in the GEDCOM (MARR:TYPE); without it the name in capital letters is saved.' => 'Naast de soorten uit de lijst (burgerlijk, ongehuwd samenwonend, samenwonen, geregistreerd partnerschap, kerkelijk) kunnen de hier geschreven soorten voor een huwelijk worden gekozen. Eén per regel: de naam, of WAARDE = naam. De WAARDE wordt in de GEDCOM opgeslagen (MARR:TYPE); zonder deze wordt de naam in hoofdletters opgeslagen.', // settings.phtml
    'Unit tests' => 'Unittests', // settings.phtml
    'The tests check the module with cases that are easy to get wrong. They only read: they change no data.' => 'De tests controleren de module met gevallen die makkelijk fout gaan. Ze lezen alleen: ze wijzigen geen gegevens.', // settings.phtml
    'Show the unit tests' => 'Toon de unittests', // settings.phtml
    'Run all the tests' => 'Voer alle tests uit', // settings.phtml
    'Results' => 'Resultaten', // settings.phtml
    'Passed' => 'Geslaagd', // settings.phtml
    'Failed' => 'Mislukt', // settings.phtml
    'Error' => 'Fout', // settings.phtml
    'Skipped' => 'Overgeslagen', // settings.phtml
    'Run' => 'Uitvoeren', // settings.phtml
    'Notes' => 'Notities', // settings.phtml
    'Keep the line breaks of the notes' => 'Regeleinden van notities behouden', // settings.phtml
    'webtrees 2.0 shows a line break of a note as a space. With this option it is shown as a line break, as webtrees 2.1 and later always do.' => 'webtrees 2.0 toont een regeleinde in een notitie als een spatie. Met deze optie wordt het als regeleinde getoond, zoals webtrees 2.1 en nieuwer altijd doen.', // settings.phtml
    'Advanced search' => 'Uitgebreid zoeken', // settings.phtml
    'Advanced search with all the options of this module' => 'Uitgebreid zoeken met alle opties van deze module', // settings.phtml
    'Replaces the advanced search page with the one of this module: burial place, birth and death place across all their events, and the options to compare places. Without it the advanced search of webtrees is used.' => 'Vervangt de pagina voor uitgebreid zoeken door die van deze module: begraafplaats, geboorte- en overlijdensplaats over al hun gebeurtenissen, en de opties om plaatsen te vergelijken. Zonder deze optie wordt het uitgebreid zoeken van webtrees gebruikt.', // settings.phtml
    'Search any text in the place fields' => 'Zoek elke tekst in de plaatsvelden', // settings.phtml
    'Besides the list of places, allow typing any text in the place fields of the advanced search. Without it only the places of the list can be searched.' => 'Naast de lijst met plaatsen kan in de plaatsvelden van het uitgebreid zoeken elke tekst worden getypt. Zonder deze optie kunnen alleen de plaatsen uit de lijst worden gezocht.', // settings.phtml
    'Use the list of places' => 'Gebruik de lijst met plaatsen', // resources/views*/search-advanced-field.phtml
    'Exact' => 'Exact', // resources/views*/search-advanced-field.phtml
    'Begins with' => 'Begint met', // resources/views*/search-advanced-field.phtml
    'Ends with' => 'Eindigt op', // resources/views*/search-advanced-field.phtml
    'Contains' => 'Bevat', // resources/views*/search-advanced-field.phtml
    'Ignore case and accents' => 'Hoofdletters en accenten negeren', // resources/views*/search-advanced-field.phtml
    'Cohabitation' => 'Samenwonen', // src/Elements/MarriageType.php
    'UID search uses only the first 32 characters. Results may include records with a similar UID prefix.' => 'Zoeken op UID gebruikt alleen de eerste 32 tekens. De resultaten kunnen records met een vergelijkbaar UID-voorvoegsel bevatten.', // MitalteliMiscFeaturesModule.php (headContent)
    'Place (%s)' => 'Plaats (%s)', // resources/views/lists/individuals-table.phtml
    'Adds UID/UUID markdown links, extended birth/death place search, COHABITATION marriage type, and more.' => 'Voegt UID/UUID-markdownlinks, uitgebreid zoeken op geboorte-/overlijdensplaats, het huwelijkstype COHABITATION en meer toe.',
    '<strong>🛑⚠️ Critical Performance Warning (Scalability Limits)</strong><br>' => '<strong>🛑⚠️ Kritieke prestatiewaarschuwing (schaalbaarheidsbeperkingen)</strong><br>',
    '<strong>Severe Slowdowns on Large Trees (UID / _UID Searches)</strong><br>' => '<strong>Ernstige vertragingen bij grote stambomen (UID- / _UID-zoekopdrachten)</strong><br>',
    'Webtrees lacks database indexes on UID and _UID fields. Because of how the current database architecture is structured, there is no way to add manual indexes to mitigate the underlying performance bottleneck. You can disable this feature in the module settings.' =>
        'Webtrees mist database-indexen op de velden UID en _UID. Vanwege de huidige opbouw van de database-architectuur is het niet mogelijk om handmatige indexen toe te voegen om dit prestatieknelpunt te verhelpen. Je kunt deze functie uitschakelen in de module-instellingen.',
];
