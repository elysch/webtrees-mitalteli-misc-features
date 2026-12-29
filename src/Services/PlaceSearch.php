<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\Services;

use Fisharebest\Webtrees\Family;
use Fisharebest\Webtrees\I18N;
use Fisharebest\Webtrees\Individual;
use Fisharebest\Webtrees\Place;
use Fisharebest\Webtrees\Registry;
use Fisharebest\Webtrees\Tree;
use MitalteliMiscFeatures\WebtreesCompat;
use Normalizer;
use Throwable;

/**
 * Place filters of the advanced search (birth / death / burial / marriage... place), for webtrees 2.0 - 2.3.
 *
 * Why the module does this itself instead of leaving it to SearchService::searchIndividualsAdvanced():
 *
 *  - webtrees 2.3-dev: the core query is broken for every place field.  It joins the place table as
 *    "indi_places" (and with the wrong key: p_id = i_id) but then filters on the alias "individual_places",
 *    which does not exist:  SQLSTATE[42S22] Column not found: 1054 Unknown column 'individual_places.p_id'.
 *
 *  - webtrees 2.1 / 2.2: the place is chosen by id, SQL narrows the result to the individuals that have an
 *    event in that place, and then PHP checks that the event of the field (BURI...) is in the place by
 *    comparing the place NAMES with "===".  The database collation is case and accent insensitive
 *    ("Ciudad de México" and "Ciudad de Mexico" share one row of the place table, and so do "Quebec" and
 *    "Québec"), PHP is not, so every record that is spelled differently from the first one that was
 *    imported is silently dropped: only SOME of the records are found.
 *
 *  - webtrees 2.0: the place is free text, matched against the places table with LIKE.
 *
 *  - The "BIRT + CHR + BAPM" / "DEAT + BURI + CREM" modifiers of this module are applied here (the core
 *    ignores modifiers of place fields).
 *
 * The core is therefore called WITHOUT the place fields (see SearchAdvancedPage) and the individuals that it
 * returns are filtered here.  When there is no other field, the candidates come from the placelinks table,
 * which has one row for every record that has an event in the place or in any place below it.
 *
 * Only PHP 7.4 syntax and methods that exist in every supported webtrees version are used.
 */
final class PlaceSearch
{
    /** Same limit as SearchService::MAX_SEARCH_RESULTS. */
    private const MAX_RESULTS = 5000;

    /** Event groups of the "BIRT + CHR + BAPM" and "DEAT + BURI + CREM" modifiers. */
    public const BIRTH_EVENTS = ['BIRT', 'CHR', 'BAPM'];
    public const DEATH_EVENTS = ['DEAT', 'BURI', 'CREM'];

    /**
     * Is this a place field of the advanced search?
     *
     *   2.1+ names: INDI:BIRT:PLAC, FAM:MARR:PLAC      2.0 names: BIRT:PLAC, FAMS:MARR:PLAC
     */
    public static function isPlaceField(string $field_name): bool
    {
        return self::parse($field_name) !== null;
    }

    /**
     * @return array{scope:string,event:string}|null scope is INDI (event of the individual) or FAM (event of
     *                                                one of the families of the individual as a spouse)
     */
    public static function parse(string $field_name): ?array
    {
        if (preg_match('/^(INDI|FAM|FAMS):([A-Z0-9_]{1,10}):PLAC$/D', $field_name, $match) === 1) {
            return ['scope' => $match[1] === 'INDI' ? 'INDI' : 'FAM', 'event' => $match[2]];
        }

        if (preg_match('/^([A-Z0-9_]{1,10}):PLAC$/D', $field_name, $match) === 1 && $match[1] !== 'FAMS' && $match[1] !== 'FAMC') {
            return ['scope' => 'INDI', 'event' => $match[1]];
        }

        return null;
    }

    /**
     * Split the fields of the search into the fields that the core can search and the place fields.
     *
     * @param array<string,string> $fields
     *
     * @return array{0:array<string,string>,1:array<string,string>}
     */
    public static function split(array $fields): array
    {
        $other  = [];
        $places = [];

        foreach ($fields as $name => $value) {
            if (self::isPlaceField((string) $name)) {
                $places[(string) $name] = $value;
            } else {
                $other[(string) $name] = $value;
            }
        }

        return [$other, $places];
    }

    /**
     * Is the value of a place field the id of a place chosen from the list (the ajax place selector of webtrees
     * 2.1+)?  The checkbox of the form sends modifiers[<field>:AJAX] = 1 (list) or 0 (any text).  Without it a
     * number is an id and anything else text.  In webtrees 2.0 the place is always typed: a number (a year,
     * a house number) is text, not the id of a place.
     *
     * @param array<string,string> $modifiers
     */
    public static function usesList(string $field_name, array $modifiers, string $value): bool
    {
        return !WebtreesCompat::isLegacyAdvancedSearch()
            && ($modifiers[$field_name . ':AJAX'] ?? '') !== '0'
            && preg_match('/^[0-9]{1,18}$/D', $value) === 1;
    }

    /** How the name of the place of an event is compared with the place that was searched. */
    public const MATCH_MODES = ['EXACT', 'BEGINS', 'ENDS', 'CONTAINS'];

    /**
     * The comparison chosen for a place field (modifiers[<field>:MATCH]; the modifiers are the one array that
     * every webtrees version forwards from the form to the page).
     *
     *   EXACT     the whole place name is the one searched
     *   BEGINS    the place name begins with it
     *   ENDS      the place name ends with it: the place and every place inside it
     *             ("Panteón, Ciudad de México, México" ends with "Ciudad de México, México")
     *   CONTAINS  the place name contains it
     *
     * Without a choice (a link, a bookmark, the FULL / SUB of an earlier version) the search is CONTAINS.  A place
     * chosen from the list (webtrees 2.1+) is always EXACT (see search()).
     *
     * @param array<string,string> $modifiers
     */
    public static function matchMode(string $field_name, array $modifiers, bool $by_id): string
    {
        $mode = $modifiers[$field_name . ':MATCH'] ?? '';

        if (in_array($mode, self::MATCH_MODES, true)) {
            return $mode;
        }

        return 'CONTAINS';
    }

    /**
     * Ignore differences in upper / lower case and accents (modifiers[<field>:IGN]; "0" turns it off).
     *
     * @param array<string,string> $modifiers
     */
    public static function ignoreCase(string $field_name, array $modifiers): bool
    {
        return ($modifiers[$field_name . ':IGN'] ?? '1') !== '0';
    }

    /**
     * Events that a place field searches.
     *
     * The birth place field searches BIRT only ("Default"), BIRT + CHR + BAPM ("AND") or one of those events; the
     * death place field the same with DEAT + BURI + CREM.  Every other place field searches its own event.
     *
     * @return array<string>
     */
    public static function events(string $field_name, string $modifier): array
    {
        $parsed = self::parse($field_name);

        if ($parsed === null) {
            return [];
        }

        $event = $parsed['event'];

        if ($parsed['scope'] === 'INDI') {
            $group = $event === 'BIRT' ? self::BIRTH_EVENTS : ($event === 'DEAT' ? self::DEATH_EVENTS : []);

            if ($group !== []) {
                if ($modifier === 'AND') {
                    return $group;
                }

                if (in_array($modifier, $group, true)) {
                    return [$modifier];
                }
            }
        }

        return [$event];
    }

    /**
     * Search the individuals that satisfy ALL the place fields.
     *
     * @param Tree                                  $tree
     * @param array<string,string>                  $place_fields field name => place id (2.1+) or place text
     * @param array<string,string>                  $modifiers
     * @param array<Individual>|null                $individuals  The result of the other fields, or null if there are no other fields
     *
     * @return array<Individual>
     */
    public static function search(Tree $tree, array $place_fields, array $modifiers, ?array $individuals): array
    {
        $criteria = [];

        foreach ($place_fields as $field_name => $value) {
            $parsed = self::parse($field_name);
            $value  = trim($value);

            if ($parsed === null || $value === '') {
                continue;
            }

            $target = self::target($tree, $value, self::usesList($field_name, $modifiers, $value));

            if ($target === null) {
                // The place does not exist (any more): nothing can match it.
                return [];
            }

            // A place chosen from the list (the ajax place selector of webtrees 2.1+) is searched as a whole place,
            // ignoring case and accents.  Typed text (always in webtrees 2.0) uses the options of the form: contains
            // and ignoring case and accents unless the user chooses otherwise.
            $by_id  = $target['mode'] === 'id';
            $ignore = $by_id ? true : self::ignoreCase($field_name, $modifiers);

            $criteria[] = [
                'scope'  => $parsed['scope'],
                'events' => self::events($field_name, $modifiers[$field_name] ?? ''),
                'target' => $target,
                'match'  => $by_id ? 'EXACT' : self::matchMode($field_name, $modifiers, false),
                'ignore' => $ignore,
                'needle' => self::normalise($target['raw'], $ignore),
            ];
        }

        if ($criteria === []) {
            return $individuals ?? [];
        }

        if ($individuals === null) {
            $individuals = self::candidates($tree, $criteria);
        }

        $found = [];

        foreach ($individuals as $individual) {
            foreach ($criteria as $criterion) {
                if (!self::individualMatches($individual, $criterion)) {
                    continue 2;
                }
            }

            $found[] = $individual;
        }

        return $found;
    }

    /**
     * What a place field is looking for.
     *
     *   - a number is the id of a row of the places table (webtrees 2.1+, chosen with the place selector):
     *     the place and every place below it;
     *   - anything else is text (webtrees 2.0, or a link with text typed by hand): the places whose name
     *     contains it.
     *
     * @return array{mode:string,name:string,id:int,raw:string}|null
     */
    private static function target(Tree $tree, string $value, bool $use_list): ?array
    {
        if ($use_list) {
            try {
                $name = Place::find((int) $value, $tree)->gedcomName();
            } catch (Throwable $exception) {
                $name = '';
            }

            if ($name === '') {
                return null;
            }

            return ['mode' => 'id', 'name' => self::normalise($name), 'id' => (int) $value, 'raw' => $name];
        }

        $name = self::normalise($value);

        return $name === '' ? null : ['mode' => 'text', 'name' => $name, 'id' => 0, 'raw' => $value];
    }

    /**
     * Make place names comparable: one space between words, ", " between the levels and, if $ignore is true, the
     * way the database does it: ignoring upper / lower case and accents.
     */
    public static function normalise(string $text, bool $ignore = true): string
    {
        $text = (string) preg_replace('/\s*,\s*/u', ', ', trim((string) preg_replace('/\s+/u', ' ', $text)));

        if (!$ignore) {
            return $text;
        }

        $text = mb_strtolower($text);

        if (class_exists(Normalizer::class)) {
            $decomposed = Normalizer::normalize($text, Normalizer::FORM_D);

            if (is_string($decomposed)) {
                return (string) preg_replace('/\p{Mn}+/u', '', $decomposed);
            }
        }

        // No intl extension: the accents of the languages written with the Latin alphabet.
        return strtr($text, [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a', 'å' => 'a', 'ā' => 'a', 'ą' => 'a', 'ă' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'ē' => 'e', 'ę' => 'e', 'ě' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'ī' => 'i', 'ı' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o', 'ø' => 'o', 'ō' => 'o', 'ő' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ū' => 'u', 'ů' => 'u', 'ű' => 'u',
            'ñ' => 'n', 'ń' => 'n', 'ň' => 'n', 'ç' => 'c', 'ć' => 'c', 'č' => 'c', 'ś' => 's', 'š' => 's',
            'ş' => 's', 'ź' => 'z', 'ż' => 'z', 'ž' => 'z', 'ý' => 'y', 'ÿ' => 'y', 'ł' => 'l', 'đ' => 'd',
            'ď' => 'd', 'ť' => 't', 'ř' => 'r', 'ß' => 'ss',
        ]);
    }

    /**
     * Does the name of the place of an event match what the field is looking for?
     *
     * @param array{target:array{mode:string,name:string,id:int,raw:string},match:string,ignore:bool,needle:string} $criterion
     */
    public static function placeMatches(string $fact_place_name, array $criterion): bool
    {
        $name   = self::normalise($fact_place_name, $criterion['ignore']);
        $needle = $criterion['needle'];

        if ($name === '' || $needle === '') {
            return false;
        }

        switch ($criterion['match']) {
            case 'EXACT':
                return $name === $needle;

            case 'BEGINS':
                return substr($name, 0, strlen($needle)) === $needle;

            case 'ENDS':
                if ($name === $needle) {
                    return true;
                }

                // A place chosen from the list is a whole place: "México" is not the end of "Nuevo México".
                $suffix = $criterion['target']['mode'] === 'id' ? ', ' . $needle : $needle;

                return strlen($name) > strlen($suffix) && substr($name, -strlen($suffix)) === $suffix;

            default:
                return strpos($name, $needle) !== false;
        }
    }

    /**
     * @param array{scope:string,events:array<string>,target:array{mode:string,name:string,id:int,raw:string},match:string,ignore:bool,needle:string} $criterion
     */
    private static function individualMatches(Individual $individual, array $criterion): bool
    {
        if ($criterion['scope'] === 'INDI') {
            foreach ($individual->facts($criterion['events']) as $fact) {
                if (self::placeMatches($fact->place()->gedcomName(), $criterion)) {
                    return true;
                }
            }

            return false;
        }

        foreach ($individual->spouseFamilies() as $family) {
            foreach ($family->facts($criterion['events']) as $fact) {
                if (self::placeMatches($fact->place()->gedcomName(), $criterion)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * The individuals that can satisfy the place fields, found with the placelinks table (so no other field is
     * needed).  Visible records only; the events are checked afterwards by individualMatches().
     *
     * @param array<array{scope:string,events:array<string>,target:array{mode:string,name:string,id:int,raw:string}}> $criteria
     *
     * @return array<Individual>
     */
    private static function candidates(Tree $tree, array $criteria): array
    {
        $xrefs = null;

        foreach ($criteria as $criterion) {
            // A place chosen by id and compared as a whole: placelinks has one row for the place and for every
            // place below it.  Otherwise the places whose name contains the (first level of the) text.
            // (EXACT and ENDS compare a whole place: the placelinks of that place.  BEGINS and CONTAINS can also match
            // places that are not inside it.)
            // When case and accents are ignored the places are compared here, not by the database: whether the database
            // ignores accents depends on the collation of its tables.
            $by_id = $criterion['target']['mode'] === 'id' && in_array($criterion['match'], ['EXACT', 'ENDS'], true) && !$criterion['ignore'];

            $place_ids = $by_id
                ? [$criterion['target']['id']]
                : self::placeIdsContaining($tree, $criterion['target']['raw'], $criterion['ignore']);

            $linked = [];

            foreach (self::linkedXrefs($tree, $place_ids) as $xref) {
                if ($criterion['scope'] === 'FAM') {
                    $family = Registry::familyFactory()->make($xref, $tree);

                    if ($family instanceof Family) {
                        foreach ($family->spouses() as $spouse) {
                            $linked[$spouse->xref()] = true;
                        }
                    }
                } else {
                    $linked[$xref] = true;
                }
            }

            $xrefs = $xrefs === null ? $linked : array_intersect_key($xrefs, $linked);
        }

        $individuals = [];

        foreach (array_keys($xrefs ?? []) as $xref) {
            $individual = Registry::individualFactory()->make((string) $xref, $tree);

            if ($individual instanceof Individual && $individual->canShow()) {
                $individuals[] = $individual;

                if (count($individuals) > self::MAX_RESULTS) {
                    self::tooManyResults();
                }
            }
        }

        return $individuals;
    }

    /**
     * The places (one row per level, "Ciudad de México") whose name contains the first level of the text.  A
     * superset of what can match: placeMatches() checks the whole name afterwards.
     *
     * The names are compared here instead of with LIKE so that the result does not depend on the collation of the
     * database (case and accents).
     *
     * @return array<int>
     */
    private static function placeIdsContaining(Tree $tree, string $text, bool $ignore): array
    {
        $db     = WebtreesCompat::db();
        $first  = self::normalise(explode(',', $text)[0], $ignore);
        $ids    = [];

        if ($first === '') {
            return [];
        }

        if (WebtreesCompat::isV23()) {
            $rows = $db::query()
                ->select('p_id', 'p_place')
                ->from('places')
                ->whereEqual('p_file', $tree->id())
                ->get();
        } else {
            $rows = $db::table('places')
                ->where('p_file', '=', $tree->id())
                ->select(['p_id', 'p_place'])
                ->get();
        }

        foreach ($rows as $row) {
            if (strpos(self::normalise((string) $row->p_place, $ignore), $first) !== false) {
                $ids[] = (int) $row->p_id;
            }
        }

        return $ids;
    }

    /**
     * Records (individuals and families) that have an event in one of the places, or below it.
     *
     * @param array<int> $place_ids
     *
     * @return array<string>
     */
    private static function linkedXrefs(Tree $tree, array $place_ids): array
    {
        if ($place_ids === []) {
            return [];
        }

        $db    = WebtreesCompat::db();
        $xrefs = [];

        if (WebtreesCompat::isV23()) {
            $rows = $db::query()
                ->select('pl_gid')
                ->distinct()
                ->from('placelinks')
                ->whereEqual('pl_file', $tree->id())
                ->whereIn('pl_p_id', $place_ids)
                ->get();
        } else {
            $rows = $db::table('placelinks')
                ->where('pl_file', '=', $tree->id())
                ->whereIn('pl_p_id', $place_ids)
                ->select(['pl_gid'])
                ->distinct()
                ->get();
        }

        foreach ($rows as $row) {
            $xrefs[] = (string) $row->pl_gid;
        }

        return $xrefs;
    }

    private static function tooManyResults(): void
    {
        $message = I18N::translate('The search returned too many results.');

        foreach (['Fisharebest\\Webtrees\\Http\\Exceptions\\HttpServiceUnavailableException', 'Fisharebest\\Webtrees\\Exceptions\\HttpServiceUnavailableException'] as $class) {
            if (class_exists($class)) {
                throw new $class($message);
            }
        }

        throw new \RuntimeException($message);
    }
}
