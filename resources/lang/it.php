<?php

declare(strict_types=1);

/**
 * Translations of the strings introduced by this module (it).
 * Loaded by MitalteliMiscFeaturesModule::customTranslations(). Keep this file free of BOM and closing tag.
 */

return [
    'Not available in this version of webtrees.' => 'Non disponibile in questa versione di webtrees.', // settings.phtml
    'UID links' => 'Link UID', // settings.phtml
    'Links to the records for the #UUID# references of the notes' => 'Link ai record per i riferimenti #UUID# delle note', // settings.phtml
    'A #UUID# or #UUID:text# in a note becomes a link to the record that has that UID. In webtrees 2.0 this also decides whether the Markdown of this module (with those links and the line breaks of the option above) replaces the Markdown of webtrees 2.0. Without it webtrees uses its own Markdown.' => 'Un #UUID# o #UUID:testo# in una nota diventa un link al record che ha quell\'UID. In webtrees 2.0 questo decide anche se il Markdown di questo modulo (con quei link e gli a capo dell\'opzione precedente) sostituisce il Markdown di webtrees 2.0. Senza di essa webtrees usa il proprio Markdown.', // settings.phtml
    'More types of union' => 'Altri tipi di unione', // settings.phtml
    'Besides the types of the list (civil, common-law, cohabitation, registered partnership, religious), the types written here can be chosen for a marriage. One per line: the name, or VALUE = name. The VALUE is what is saved in the GEDCOM (MARR:TYPE); without it the name in capital letters is saved.' => 'Oltre ai tipi dell\'elenco (civile, di fatto, convivenza, unione registrata, religioso), i tipi scritti qui si possono scegliere per un matrimonio. Uno per riga: il nome, oppure VALORE = nome. Il VALORE è ciò che viene salvato nel GEDCOM (MARR:TYPE); senza di esso viene salvato il nome in maiuscolo.', // settings.phtml
    'Unit tests' => 'Test unitari', // settings.phtml
    'The tests check the module with cases that are easy to get wrong. They only read: they change no data.' => 'I test controllano il modulo con casi facili da sbagliare. Leggono soltanto: non modificano nessun dato.', // settings.phtml
    'Show the unit tests' => 'Mostra i test unitari', // settings.phtml
    'Run all the tests' => 'Esegui tutti i test', // settings.phtml
    'Results' => 'Risultati', // settings.phtml
    'Passed' => 'Superato', // settings.phtml
    'Failed' => 'Fallito', // settings.phtml
    'Error' => 'Errore', // settings.phtml
    'Skipped' => 'Saltato', // settings.phtml
    'Run' => 'Esegui', // settings.phtml
    'Notes' => 'Note', // settings.phtml
    'Keep the line breaks of the notes' => 'Mantieni gli a capo delle note', // settings.phtml
    'webtrees 2.0 shows a line break of a note as a space. With this option it is shown as a line break, as webtrees 2.1 and later always do.' => 'webtrees 2.0 mostra un a capo di una nota come uno spazio. Con questa opzione viene mostrato come a capo, come fanno sempre webtrees 2.1 e successivi.', // settings.phtml
    'Advanced search' => 'Ricerca avanzata', // settings.phtml
    'Advanced search with all the options of this module' => 'Ricerca avanzata con tutte le opzioni di questo modulo', // settings.phtml
    'Replaces the advanced search page with the one of this module: burial place, birth and death place across all their events, and the options to compare places. Without it the advanced search of webtrees is used.' => 'Sostituisce la pagina di ricerca avanzata con quella di questo modulo: luogo di sepoltura, luogo di nascita e di morte in tutti i loro eventi, e le opzioni per confrontare i luoghi. Senza di essa si usa la ricerca avanzata di webtrees.', // settings.phtml
    'Search any text in the place fields' => 'Cerca qualsiasi testo nei campi del luogo', // settings.phtml
    'Besides the list of places, allow typing any text in the place fields of the advanced search. Without it only the places of the list can be searched.' => 'Oltre all\'elenco dei luoghi, consente di digitare qualsiasi testo nei campi del luogo della ricerca avanzata. Senza questa opzione si possono cercare solo i luoghi dell\'elenco.', // settings.phtml
    'Use the list of places' => 'Usa l\'elenco dei luoghi', // resources/views*/search-advanced-field.phtml
    'Exact' => 'Esatta', // resources/views*/search-advanced-field.phtml
    'Begins with' => 'Inizia con', // resources/views*/search-advanced-field.phtml
    'Ends with' => 'Finisce con', // resources/views*/search-advanced-field.phtml
    'Contains' => 'Contiene', // resources/views*/search-advanced-field.phtml
    'Ignore case and accents' => 'Ignora maiuscole, minuscole e accenti', // resources/views*/search-advanced-field.phtml
    'Cohabitation' => 'Convivenza', // src/Elements/MarriageType.php
    'UID search uses only the first 32 characters. Results may include records with a similar UID prefix.' => 'La ricerca per UID utilizza solo i primi 32 caratteri. I risultati possono includere record con un prefisso UID simile.', // MitalteliMiscFeaturesModule.php (headContent)
    'Place (%s)' => 'Luogo (%s)', // resources/views/lists/individuals-table.phtml
    'Adds UID/UUID markdown links, extended birth/death place search, COHABITATION marriage type, and more.' => 'Aggiunge collegamenti Markdown UID/UUID, ricerca estesa dei luoghi di nascita/morte, tipo di matrimonio COHABITATION e altro ancora.',
    '<strong>🛑⚠️ Critical Performance Warning (Scalability Limits)</strong><br>' => '<strong>🛑⚠️ Avviso critico sulle prestazioni (limiti di scalabilità)</strong><br>',
    '<strong>Severe Slowdowns on Large Trees (UID / _UID Searches)</strong><br>' => '<strong>Gravi rallentamenti su alberi di grandi dimensioni (ricerche UID / _UID)</strong><br>',
    'Webtrees lacks database indexes on UID and _UID fields. Because of how the current database architecture is structured, there is no way to add manual indexes to mitigate the underlying performance bottleneck. You can disable this feature in the module settings.' =>
        'Webtrees non dispone di indici di database sui campi UID e _UID. A causa della struttura attuale dell’architettura del database, non è possibile aggiungere indici manuali per mitigare questo collo di bottiglia nelle prestazioni. Puoi disabilitare questa funzione nelle impostazioni del modulo.',
];
