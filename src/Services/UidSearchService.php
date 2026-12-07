<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\Services;

use Fisharebest\Webtrees\Services\SearchService;
use Fisharebest\Webtrees\Tree;
use MitalteliMiscFeatures\WebtreesCompat;

/**
 * Extends SearchService with a corrected rawGedcomFilter for all supported webtrees versions
 * (2.0 - 2.3: the core rawGedcomFilter still recognises only two UID formats).
 *
 * The database is accessed through Fisharebest\Webtrees\DB, which exists in every supported
 * version: DB::table() in 2.0 - 2.2 (Illuminate query builder) and DB::query() in 2.3 (the new
 * Fisharebest query builder, which no longer has the same API).
 *
 * The problem in the unpatched 2.1/2.0 core:
 *   rawGedcomFilter() checks search terms against a hard-coded regex that only
 *   recognises two UID formats (UUID v4 with dashes, and 36 hex chars).
 *   38-char Ancestry UIDs are not recognised, so their _UID lines are stripped
 *   before the content search and the records are never found.
 *
 * This subclass overrides searchIndividuals() and searchFamilies() — the only
 * two methods that call rawGedcomFilter() — with an identical implementation
 * except that the UID detection regex uses GedcomUid::REGEX_UID, which covers
 * all three formats including 38-char UIDs.
 *
 * The private parent helpers (whereTrees, whereSearch, rowLimiter, *RowMapper)
 * are accessed via ReflectionMethod to avoid code duplication.
 *
 * Collection classes:
 *   The parent methods SearchService::searchFamilies() / searchIndividuals() return
 *   Illuminate\Support\Collection in webtrees 2.0 - 2.2 and Fisharebest\Collection\Collection in 2.3.
 *   PHP checks the return type of an overriding method when the class is declared, so a single declaration
 *   cannot be valid in both generations (in 2.3 the Illuminate class does not even exist, which is the fatal
 *   error "Could not check compatibility ... because class Illuminate\Support\Collection is not available").
 *   The class is therefore declared once per generation, choosing the variant whose return type is the one
 *   of the installed core (WebtreesCompat::searchCollectionClass(), read from the core by reflection).
 *   Both variants share all the logic through UidSearchServiceTrait.
 */

if (WebtreesCompat::searchCollectionClass() === WebtreesCompat::FISHAREBEST_COLLECTION) {
    // webtrees 2.3+
    class UidSearchService extends SearchService
    {
        use UidSearchServiceTrait;

        /**
         * @param array<Tree>   $trees
         * @param array<string> $search
         *
         * @return \Fisharebest\Collection\Collection<\Fisharebest\Webtrees\Family>
         */
        public function searchFamilies(array $trees, array $search): \Fisharebest\Collection\Collection
        {
            return $this->uidSearchFamilies($trees, $search);
        }

        /**
         * @param array<Tree>   $trees
         * @param array<string> $search
         *
         * @return \Fisharebest\Collection\Collection<\Fisharebest\Webtrees\Individual>
         */
        public function searchIndividuals(array $trees, array $search): \Fisharebest\Collection\Collection
        {
            return $this->uidSearchIndividuals($trees, $search);
        }
    }
} else {
    // webtrees 2.0 - 2.2
    class UidSearchService extends SearchService
    {
        use UidSearchServiceTrait;

        /**
         * @param array<Tree>   $trees
         * @param array<string> $search
         *
         * @return \Illuminate\Support\Collection<int,\Fisharebest\Webtrees\Family>
         */
        public function searchFamilies(array $trees, array $search): \Illuminate\Support\Collection
        {
            return $this->uidSearchFamilies($trees, $search);
        }

        /**
         * @param array<Tree>   $trees
         * @param array<string> $search
         *
         * @return \Illuminate\Support\Collection<int,\Fisharebest\Webtrees\Individual>
         */
        public function searchIndividuals(array $trees, array $search): \Illuminate\Support\Collection
        {
            return $this->uidSearchIndividuals($trees, $search);
        }
    }
}
