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
        if (preg_match('/^(INDI|FAM|FAMS):([A-Z0-9_]{1,10}):PLAC$/', $field_name, $match) === 1) {
            return ['scope' => $match[1] === 'INDI' ? 'INDI' : 'FAM', 'event' => $match[2]];
        }

        if (preg_match('/^([A-Z0-9_]{1,10}):PLAC$/', $field_name, $match) === 1 && $match[1] !== 'FAMS' && $match[1] !== 'FAMC') {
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
     * Did the user ask for an exact match of this place field?  The checkbox sends modifiers[<field>:EXACT] = 1
     * (the modifiers are the one array that every webtrees version forwards from the form to the page).
     *
     * @param array<string,string> $modifiers
     */
    public static function isExact(string $field_name, array $modifiers): bool
    {
        return ($modifiers[$field_name . ':EXACT'] ?? '') === '1';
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

            $target = self::target($tree, $value);

            if ($target === null) {
                // The place does not exist (any more): nothing can match it.
                return [];
            }

            $criteria[] = [
                'scope'  => $parsed['scope'],
                'events' => self::events($field_name, $modifiers[$field_name] ?? ''),
                'target' => $target,
                'exact'  => self::isExact($field_name, $modifiers),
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
     * @return array{mode:string,name:string,id:int}|null
     */
    private static function target(Tree $tree, string $value): ?array
    {
        if (preg_match('/^[0-9]{1,18}$/', $value) === 1) {
            try {
                $name = Place::find((int) $value, $tree)->gedcomName();
            } catch (Throwable $exception) {
                $name = '';
            }

            if ($name === '') {
                return null;
            }

            return ['mode' => 'id', 'name' => self::normalise($name), 'id' => (int) $value];
        }

        $name = self::normalise($value);

        return $name === '' ? null : ['mode' => 'text', 'name' => $name, 'id' => 0];
    }

    /**
     * Compare place names the way the database does: ignoring case, accents and spaces around the commas.
     */
    public static function normalise(string $text): string
    {
        $text = (string) preg_replace('/\s*,\s*/u', ', ', trim((string) preg_replace('/\s+/u', ' ', $text)));
        $text = mb_strtolower($text);

        if (class_exists(Normalizer::class)) {
            $decomposed = Normalizer::normalize($text, Normalizer::FORM_D);

            if (is_string($decomposed)) {
                $text = (string) preg_replace('/\p{Mn}+/u', '', $decomposed);
            }
        }

        return $text;
    }

    /**
     * Does the (normalised) name of the place of an event match what the field is looking for?
     *
     * @param array{mode:string,name:string,id:int} $target
     */
    public static function placeMatches(string $fact_place_name, array $target, bool $exact = false): bool
    {
        $name = self::normalise($fact_place_name);

        if ($name === '') {
            return false;
        }

        // "Exact match": the whole place name is the one searched, not a place inside it (id) or a name that
        // merely contains the text (text).
        if ($exact) {
            return $name === $target['name'];
        }

        if ($target['mode'] === 'text') {
            return mb_strpos($name, $target['name']) !== false;
        }

        // The place itself or any place below it ("Panteón, Ciudad de México, México" is in "Ciudad de México, México").
        $suffix = ', ' . $target['name'];

        return $name === $target['name'] || (strlen($name) > strlen($suffix) && substr($name, -strlen($suffix)) === $suffix);
    }

    /**
     * @param array{scope:string,events:array<string>,target:array{mode:string,name:string,id:int},exact:bool} $criterion
     */
    private static function individualMatches(Individual $individual, array $criterion): bool
    {
        if ($criterion['scope'] === 'INDI') {
            foreach ($individual->facts($criterion['events']) as $fact) {
                if (self::placeMatches($fact->place()->gedcomName(), $criterion['target'], $criterion['exact'])) {
                    return true;
                }
            }

            return false;
        }

        foreach ($individual->spouseFamilies() as $family) {
            foreach ($family->facts($criterion['events']) as $fact) {
                if (self::placeMatches($fact->place()->gedcomName(), $criterion['target'], $criterion['exact'])) {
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
     * @param array<array{scope:string,events:array<string>,target:array{mode:string,name:string,id:int}}> $criteria
     *
     * @return array<Individual>
     */
    private static function candidates(Tree $tree, array $criteria): array
    {
        $xrefs = null;

        foreach ($criteria as $criterion) {
            $place_ids = $criterion['target']['mode'] === 'id'
                ? [$criterion['target']['id']]
                : self::placeIdsContaining($tree, $criterion['target']['name']);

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
     * @return array<int>
     */
    private static function placeIdsContaining(Tree $tree, string $text): array
    {
        $db   = WebtreesCompat::db();
        // The places table has one row per level ("Ciudad de México"), so only the first level of a text such as
        // "Ciudad de México, México" can be looked for there; placeMatches() checks the rest.
        $first = trim(explode(',', $text)[0]);
        $like  = '%' . addcslashes($first, '\\%_') . '%';
        $ids  = [];

        if (WebtreesCompat::isV23()) {
            $rows = $db::query()
                ->select('p_id')
                ->from('places')
                ->whereEqual('p_file', $tree->id())
                ->whereILike('p_place', $like)
                ->get();
        } else {
            $rows = $db::table('places')
                ->where('p_file', '=', $tree->id())
                ->where('p_place', 'LIKE', $like)
                ->select(['p_id'])
                ->get();
        }

        foreach ($rows as $row) {
            $ids[] = (int) $row->p_id;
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
