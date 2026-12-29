<?php

declare(strict_types=1);

/**
 * Translations of the strings introduced by this module (de).
 * Loaded by MitalteliMiscFeaturesModule::customTranslations(). Keep this file free of BOM and closing tag.
 */

return [
    'Not available in this version of webtrees.' => 'In dieser Version von webtrees nicht verfügbar.', // settings.phtml
    'UID links' => 'UID-Links', // settings.phtml
    'Links to the records for the #UUID# references of the notes' => 'Links zu den Datensätzen für die #UUID#-Verweise in den Notizen', // settings.phtml
    'A #UUID# or #UUID:text# in a note becomes a link to the record that has that UID. In webtrees 2.0 this also decides whether the Markdown of this module (with those links and the line breaks of the option above) replaces the Markdown of webtrees 2.0. Without it webtrees uses its own Markdown.' => 'Eine #UUID# oder #UUID:Text# in einer Notiz wird zu einem Link auf den Datensatz mit dieser UID. In webtrees 2.0 entscheidet dies auch, ob das Markdown dieses Moduls (mit diesen Links und den Zeilenumbrüchen der obigen Option) das Markdown von webtrees 2.0 ersetzt. Ohne sie verwendet webtrees sein eigenes Markdown.', // settings.phtml
    'More types of union' => 'Weitere Verbindungsarten', // settings.phtml
    'Besides the types of the list (civil, common-law, cohabitation, registered partnership, religious), the types written here can be chosen for a marriage. One per line: the name, or VALUE = name. The VALUE is what is saved in the GEDCOM (MARR:TYPE); without it the name in capital letters is saved.' => 'Zusätzlich zu den Arten der Liste (standesamtlich, wilde Ehe, Zusammenleben, eingetragene Partnerschaft, kirchlich) können die hier geschriebenen Arten für eine Ehe gewählt werden. Eine pro Zeile: der Name oder WERT = Name. Der WERT wird im GEDCOM gespeichert (MARR:TYPE); ohne ihn wird der Name in Großbuchstaben gespeichert.', // settings.phtml
    'Unit tests' => 'Unit-Tests', // settings.phtml
    'The tests check the module with cases that are easy to get wrong. They only read: they change no data.' => 'Die Tests prüfen das Modul mit Fällen, die leicht falsch gelöst werden. Sie lesen nur: Sie ändern keine Daten.', // settings.phtml
    'Show the unit tests' => 'Unit-Tests anzeigen', // settings.phtml
    'Run all the tests' => 'Alle Tests ausführen', // settings.phtml
    'Results' => 'Ergebnisse', // settings.phtml
    'Passed' => 'Bestanden', // settings.phtml
    'Failed' => 'Fehlgeschlagen', // settings.phtml
    'Error' => 'Fehler', // settings.phtml
    'Skipped' => 'Übersprungen', // settings.phtml
    'Run' => 'Ausführen', // settings.phtml
    'Notes' => 'Notizen', // settings.phtml
    'Keep the line breaks of the notes' => 'Zeilenumbrüche der Notizen beibehalten', // settings.phtml
    'webtrees 2.0 shows a line break of a note as a space. With this option it is shown as a line break, as webtrees 2.1 and later always do.' => 'webtrees 2.0 zeigt einen Zeilenumbruch in einer Notiz als Leerzeichen an. Mit dieser Option wird er als Zeilenumbruch angezeigt, wie es webtrees 2.1 und neuer immer tun.', // settings.phtml
    'Advanced search' => 'Erweiterte Suche', // settings.phtml
    'Advanced search with all the options of this module' => 'Erweiterte Suche mit allen Optionen dieses Moduls', // settings.phtml
    'Replaces the advanced search page with the one of this module: burial place, birth and death place across all their events, and the options to compare places. Without it the advanced search of webtrees is used.' => 'Ersetzt die Seite der erweiterten Suche durch die dieses Moduls: Begräbnisort, Geburts- und Sterbeort über alle ihre Ereignisse und die Optionen zum Vergleichen von Orten. Ohne sie wird die erweiterte Suche von webtrees verwendet.', // settings.phtml
    'Search any text in the place fields' => 'Beliebigen Text in den Ortsfeldern suchen', // settings.phtml
    'Besides the list of places, allow typing any text in the place fields of the advanced search. Without it only the places of the list can be searched.' => 'Erlaubt zusätzlich zur Ortsliste die Eingabe beliebigen Textes in den Ortsfeldern der erweiterten Suche. Ohne diese Option können nur die Orte der Liste gesucht werden.', // settings.phtml
    'Use the list of places' => 'Ortsliste verwenden', // resources/views*/search-advanced-field.phtml
    'Exact' => 'Exakt', // resources/views*/search-advanced-field.phtml
    'Begins with' => 'Beginnt mit', // resources/views*/search-advanced-field.phtml
    'Ends with' => 'Endet mit', // resources/views*/search-advanced-field.phtml
    'Contains' => 'Enthält', // resources/views*/search-advanced-field.phtml
    'Ignore case and accents' => 'Groß-/Kleinschreibung und Akzente ignorieren', // resources/views*/search-advanced-field.phtml
    'Cohabitation' => 'Nichteheliche Lebensgemeinschaft', // src/Elements/MarriageType.php
    'UID search uses only the first 32 characters. Results may include records with a similar UID prefix.' => 'Die UID-Suche verwendet nur die ersten 32 Zeichen. Die Ergebnisse können Datensätze mit einem ähnlichen UID-Präfix enthalten.', // MitalteliMiscFeaturesModule.php (headContent)
    'Place (%s)' => 'Ort (%s)', // resources/views/lists/individuals-table.phtml
    'Adds UID/UUID markdown links, extended birth/death place search, COHABITATION marriage type, and more.' => 'Fügt UID/UUID-Markdown-Links, erweiterte Suche nach Geburts-/Sterbeorten, den Ehetyp COHABITATION und mehr hinzu.',
    '<strong>🛑⚠️ Critical Performance Warning (Scalability Limits)</strong><br>' => '<strong>🛑⚠️ Kritische Leistungswarnung (Skalierbarkeitsgrenzen)</strong><br>',
    '<strong>Severe Slowdowns on Large Trees (UID / _UID Searches)</strong><br>' => '<strong>Starke Verlangsamungen bei großen Stammbäumen (UID- / _UID-Suchen)</strong><br>',
    'Webtrees lacks database indexes on UID and _UID fields. Because of how the current database architecture is structured, there is no way to add manual indexes to mitigate the underlying performance bottleneck. You can disable this feature in the module settings.' =>
        'In Webtrees fehlen Datenbankindizes für die Felder UID und _UID. Aufgrund der aktuellen Datenbankarchitektur gibt es keine Möglichkeit, manuelle Indizes hinzuzufügen, um diesen Leistungsengpass zu beheben. Sie können diese Funktion in den Moduleinstellungen deaktivieren.',
];
