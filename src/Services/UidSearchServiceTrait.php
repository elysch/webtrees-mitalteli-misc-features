<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\Services;

use Closure;
use Fisharebest\Webtrees\DB;
use Fisharebest\Webtrees\Gedcom;
use Fisharebest\Webtrees\GedcomRecord;
use Fisharebest\Webtrees\I18N;
use Fisharebest\Webtrees\Services\SearchService;
use Fisharebest\Webtrees\Tree;
use MitalteliMiscFeatures\GedcomUid;
use MitalteliMiscFeatures\WebtreesCompat;
use ReflectionMethod;
use stdClass;

/**
 * Version independent part of UidSearchService.
 *
 * Nothing in this trait declares a return type that mentions a Collection class: the parent method
 * SearchService::searchFamilies() / searchIndividuals() returns Illuminate\Support\Collection in
 * webtrees 2.0 - 2.2 but Fisharebest\Collection\Collection in 2.3, and PHP requires an overriding method
 * to declare a compatible return type.  The two thin public methods that carry the right return type
 * live in UidSearchService.php (one declaration per generation of webtrees); they delegate to the
 * methods below.
 *
 * Syntax is kept compatible with the oldest PHP that webtrees 2.1 runs on (no named arguments, no match).
 */
trait UidSearchServiceTrait
{
    /**
     * @param array<Tree>   $trees
     * @param array<string> $search
     *
     * @return object The collection of Family records (the class depends on the webtrees version).
     */
    protected function uidSearchFamilies(array $trees, array $search)
    {
        return $this->uidSearch('families', 'f_file', 'f_id', 'f_gedcom', 'familyRowMapper', $trees, $search);
    }

    /**
     * @param array<Tree>   $trees
     * @param array<string> $search
     *
     * @return object The collection of Individual records (the class depends on the webtrees version).
     */
    protected function uidSearchIndividuals(array $trees, array $search)
    {
        return $this->uidSearch('individuals', 'i_file', 'i_id', 'i_gedcom', 'individualRowMapper', $trees, $search);
    }

    /**
     * @param array<Tree>   $trees
     * @param array<string> $search
     *
     * @return object
     */
    private function uidSearch(
        string $table,
        string $file_column,
        string $xref_column,
        string $gedcom_column,
        string $row_mapper,
        array $trees,
        array $search
    ) {
        $like_terms = $this->uidLikeTerms($search);

        $search = array_map(
            static fn (string $x): string => WebtreesCompat::normalize($x),
            $search
        );

        if (WebtreesCompat::searchCollectionClass() === WebtreesCompat::FISHAREBEST_COLLECTION) {
            // webtrees 2.3+: the private helpers of the parent class are the same as in the unpatched core
            // (whereSearch() returns a Closure for whereNested(), the others return Closures for map()),
            // and the query builder wraps the rows in the collection class that we ask for.
            $collection_class = WebtreesCompat::FISHAREBEST_COLLECTION;

            $tree_ids = array_map(static fn (Tree $tree): int => $tree->id(), $trees);

            return DB::query()
                ->select($file_column, $xref_column, $gedcom_column)
                ->from($table)
                ->whereIn($file_column, $tree_ids)
                ->whereNested($this->call('whereSearch', $gedcom_column, $like_terms))
                ->get(stdClass::class, $collection_class)
                ->map($this->call('rowLimiter'))
                ->map($this->call($row_mapper))
                ->filter(GedcomRecord::accessFilter())
                ->filter($this->correctedRawGedcomFilter($search));
        }

        // webtrees 2.0 - 2.2 (Illuminate query builder and collections).
        // webtrees 2.0 has no Fisharebest\Webtrees\DB class: WebtreesCompat::db() gives the right one.
        $db    = WebtreesCompat::db();
        $query = $db::table($table);

        $this->call('whereTrees', $query, $file_column, $trees);
        $this->call('whereSearch', $query, $gedcom_column, $like_terms);

        return $query
            ->get()
            ->each($this->call('rowLimiter'))
            ->map($this->call($row_mapper))
            ->filter(GedcomRecord::accessFilter())
            ->filter($this->correctedRawGedcomFilter($search));
    }

    // -------------------------------------------------------------------------
    // UID-aware LIKE search terms
    // -------------------------------------------------------------------------

    /**
     * For UID search terms, return only the first 32 hex chars as the LIKE
     * pattern. This is needed because:
     *   - A 36-char UID and the 38-char Ancestry variant share the same first
     *     32 chars but differ after position 32.
     *   - Using the full 36-char term as a LIKE pattern would NOT match the
     *     38-char stored value (and vice versa).
     *   - Using 32 chars as the LIKE term matches BOTH variants.
     *   - correctedRawGedcomFilter then does exact mb_stripos matching with
     *     the ORIGINAL full search term to filter false positives.
     *
     * Non-UID search terms are returned unchanged.
     *
     * @param array<string> $search_terms
     * @return array<string>
     */
    private function uidLikeTerms(array $search_terms): array
    {
        $uid_regex = '/^(' . GedcomUid::REGEX_UID . ')$/i';

        return array_map(
            static function (string $term) use ($uid_regex): string {
                if (preg_match($uid_regex, $term) === 1) {
                    // Strip any dashes, then use first 32 hex chars
                    $hex = preg_replace('/[^0-9a-fA-F]/', '', $term);
                    return substr($hex, 0, 32);
                }
                return $term;
            },
            $search_terms
        );
    }

    // -------------------------------------------------------------------------
    // Corrected rawGedcomFilter (identical to parent except the UID regex)
    // -------------------------------------------------------------------------

    /**
     * Like SearchService::rawGedcomFilter() but uses GedcomUid::REGEX_UID
     * instead of the two-format regex hard-coded in the unpatched 2.1/2.0 core.
     *
     * The core only recognises:
     *   - xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx  (UUID v4, 36 chars with dashes)
     *   - [0-9A-F]{36}                           (36 hex chars, no dashes)
     *
     * GedcomUid::REGEX_UID additionally covers:
     *   - [0-9a-fA-F]{38}                        (Ancestry-style, 38 hex chars)
     *
     * When a search term matches ANY UID format, _UID lines are preserved in
     * the GEDCOM before the content search — otherwise they are stripped and
     * the record is never found.
     */
    private function correctedRawGedcomFilter(array $search_terms): Closure
    {
        $uid_regex = '/^(' . GedcomUid::REGEX_UID . ')$/i';

        return static function (GedcomRecord $record) use ($search_terms, $uid_regex): bool {
            $is_uid_search = array_filter(
                $search_terms,
                static fn (string $term): bool => preg_match($uid_regex, $term) === 1
            ) !== [];

            if ($is_uid_search) {
                // UID search: preserve _UID lines, only strip _WT_USER
                $gedcom = preg_replace('/\n\d _WT_USER .*/', '', $record->gedcom());
            } else {
                // Normal search: strip all UID/_UID/_WT_USER lines
                $gedcom = preg_replace('/\n\d (UID|_UID|_WT_USER) .*/', '', $record->gedcom());
            }

            $gedcom = preg_replace(
                '/\n\d ' . Gedcom::REGEX_TAG . '( @' . Gedcom::REGEX_XREF . '@)?/',
                '',
                $gedcom
            );

            $gedcom = WebtreesCompat::normalize($gedcom);

            foreach ($search_terms as $search_term) {
                if ($is_uid_search && preg_match($uid_regex, $search_term) === 1) {
                    // For UID terms: use the 32-char hex prefix so that a
                    // 36-char searched UID also matches a 38-char stored UID
                    // (both share the same first 32 hex chars).
                    // This also correctly matches the UID when mentioned in
                    // notes or other free-text fields.
                    $prefix = substr(preg_replace('/[^0-9a-fA-F]/', '', $search_term), 0, 32);
                    if (mb_stripos($gedcom, $prefix) === false) {
                        return false;
                    }
                } else {
                    // Normal search term: exact substring match
                    if (mb_stripos($gedcom, $search_term) === false) {
                        return false;
                    }
                }
            }

            return true;
        };
    }

    // -------------------------------------------------------------------------
    // Reflection helper to access private parent methods
    // -------------------------------------------------------------------------

    private function call(string $method, ...$args)
    {
        static $cache = [];

        if (!isset($cache[$method])) {
            $ref = new ReflectionMethod(SearchService::class, $method);
            // Needed to call the 'private' method before PHP 8.1 (a no-op, and deprecated in later PHP versions).
            if (PHP_VERSION_ID < 80100) {
                $ref->setAccessible(true);
            }
            $cache[$method] = $ref;
        }

        return $cache[$method]->invoke($this, ...$args);
    }
}
