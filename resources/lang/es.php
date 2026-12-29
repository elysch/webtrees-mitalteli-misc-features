<?php

declare(strict_types=1);

/**
 * Translations of the strings introduced by this module (es).
 * Loaded by MitalteliMiscFeaturesModule::customTranslations(). Keep this file free of BOM and closing tag.
 */

return [
    'Not available in this version of webtrees.' => 'No disponible en esta versión de webtrees.', // settings.phtml
    'UID links' => 'Ligas UID', // settings.phtml
    'Links to the records for the #UUID# references of the notes' => 'Ligas a los registros para las referencias #UUID# de las notas', // settings.phtml
    'A #UUID# or #UUID:text# in a note becomes a link to the record that has that UID. In webtrees 2.0 this also decides whether the Markdown of this module (with those links and the line breaks of the option above) replaces the Markdown of webtrees 2.0. Without it webtrees uses its own Markdown.' => 'Un #UUID# o #UUID:texto# en una nota se convierte en una liga al registro que tiene ese UID. En webtrees 2.0 esto también decide si el Markdown de este módulo (con esas ligas y los saltos de renglón de la opción anterior) reemplaza al Markdown de webtrees 2.0. Sin ella webtrees usa su propio Markdown.', // settings.phtml
    'More types of union' => 'Más tipos de unión', // settings.phtml
    'Besides the types of the list (civil, common-law, cohabitation, registered partnership, religious), the types written here can be chosen for a marriage. One per line: the name, or VALUE = name. The VALUE is what is saved in the GEDCOM (MARR:TYPE); without it the name in capital letters is saved.' => 'Además de los tipos de la lista (civil, unión libre, concubinato, pareja registrada, religioso), los tipos escritos aquí se pueden elegir para un matrimonio. Uno por línea: el nombre, o VALOR = nombre. El VALOR es lo que se guarda en el GEDCOM (MARR:TYPE); sin él se guarda el nombre en mayúsculas.', // settings.phtml
    'Unit tests' => 'Pruebas unitarias', // settings.phtml
    'The tests check the module with cases that are easy to get wrong. They only read: they change no data.' => 'Las pruebas revisan el módulo con casos que es fácil resolver mal. Solo leen: no cambian ningún dato.', // settings.phtml
    'Show the unit tests' => 'Mostrar las pruebas unitarias', // settings.phtml
    'Run all the tests' => 'Ejecutar todas las pruebas', // settings.phtml
    'Results' => 'Resultados', // settings.phtml
    'Passed' => 'Pasó', // settings.phtml
    'Failed' => 'Falló', // settings.phtml
    'Error' => 'Error', // settings.phtml
    'Skipped' => 'Omitida', // settings.phtml
    'Run' => 'Ejecutar', // settings.phtml
    'Notes' => 'Notas', // settings.phtml
    'Keep the line breaks of the notes' => 'Respetar los saltos de renglón de las notas', // settings.phtml
    'webtrees 2.0 shows a line break of a note as a space. With this option it is shown as a line break, as webtrees 2.1 and later always do.' => 'webtrees 2.0 muestra un salto de renglón de una nota como un espacio. Con esta opción se muestra como salto de renglón, como siempre hacen webtrees 2.1 y posteriores.', // settings.phtml
    'Advanced search' => 'Búsqueda avanzada', // settings.phtml
    'Advanced search with all the options of this module' => 'Búsqueda avanzada con todas las opciones de este módulo', // settings.phtml
    'Replaces the advanced search page with the one of this module: burial place, birth and death place across all their events, and the options to compare places. Without it the advanced search of webtrees is used.' => 'Reemplaza la página de búsqueda avanzada por la de este módulo: lugar de entierro, lugar de nacimiento y de defunción en todos sus eventos, y las opciones para comparar lugares. Sin ella se usa la búsqueda avanzada de webtrees.', // settings.phtml
    'Search any text in the place fields' => 'Buscar cualquier texto en los campos de lugar', // settings.phtml
    'Besides the list of places, allow typing any text in the place fields of the advanced search. Without it only the places of the list can be searched.' => 'Además de la lista de lugares, permite escribir cualquier texto en los campos de lugar de la búsqueda avanzada. Sin esta opción solo se pueden buscar los lugares de la lista.', // settings.phtml
    'Use the list of places' => 'Usar la lista de lugares', // resources/views*/search-advanced-field.phtml
    'Exact' => 'Exacta', // resources/views*/search-advanced-field.phtml
    'Begins with' => 'Empieza con', // resources/views*/search-advanced-field.phtml
    'Ends with' => 'Termina con', // resources/views*/search-advanced-field.phtml
    'Contains' => 'Contiene', // resources/views*/search-advanced-field.phtml
    'Ignore case and accents' => 'Ignorar mayúsculas, minúsculas y acentos', // resources/views*/search-advanced-field.phtml
    'Cohabitation' => 'Cohabitación', // src/Elements/MarriageType.php
    'UID search uses only the first 32 characters. Results may include records with a similar UID prefix.' => 'La búsqueda por UID utiliza solo los primeros 32 caracteres. Los resultados pueden incluir registros con un prefijo de UID similar.', // MitalteliMiscFeaturesModule.php (headContent)
    'Place (%s)' => 'Lugar (%s)', // resources/views/lists/individuals-table.phtml
    'Adds UID/UUID markdown links, extended birth/death place search, COHABITATION marriage type, and more.' => 'Añade enlaces Markdown de UID/UUID, búsqueda ampliada de lugares de nacimiento/defunción, tipo de matrimonio COHABITATION y más.',
    '<strong>🛑⚠️ Critical Performance Warning (Scalability Limits)</strong><br>' => '<strong>🛑⚠️ Advertencia crítica de rendimiento (límites de escalabilidad)</strong><br>',
    '<strong>Severe Slowdowns on Large Trees (UID / _UID Searches)</strong><br>' => '<strong>Ralentizaciones graves en árboles grandes (búsquedas de UID / _UID)</strong><br>',
    'Webtrees lacks database indexes on UID and _UID fields. Because of how the current database architecture is structured, there is no way to add manual indexes to mitigate the underlying performance bottleneck. You can disable this feature in the module settings.' =>
        'Webtrees carece de índices de base de datos en los campos UID y _UID. Debido a cómo está estructurada la arquitectura actual de la base de datos, no es posible añadir índices manuales para mitigar este cuello de botella de rendimiento. Puedes desactivar esta función en la configuración del módulo.',
];
