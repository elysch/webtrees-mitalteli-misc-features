<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\CommonMark;

use Fisharebest\Webtrees\Auth;
use Fisharebest\Webtrees\GedcomRecord;
use Fisharebest\Webtrees\Tree;
use MitalteliMiscFeatures\GedcomUid;
use MitalteliMiscFeatures\Services\UidSearchService;
use MitalteliMiscFeatures\WebtreesCompat;

/**
 * Finds the record that a #UUID# reference of a note points to.
 *
 * Shared by the two CommonMark parsers of the module: UidParser (league/commonmark 2.x: webtrees 2.1+) and
 * UidParserLegacy (league/commonmark 1.x: webtrees 2.0).  It knows nothing about CommonMark.
 *
 * Version compatibility (2.0 / 2.1 / 2.2+):
 *   Gedcom::REGEX_UID and the corrected rawGedcomFilter exist only in the custom patch — they were never merged
 *   into the official webtrees core.  UidSearchService is therefore used on all versions.
 */
class UidResolver
{
    /**
     * #<UID># or #<UID>:text#  (without delimiters; the text may contain "\#").
     */
    public const PATTERN = '#(' . GedcomUid::REGEX_UID . ')(?::(.+?[^\\\\]))?#';

    /**
     * Maximum number of DIFFERENT uids resolved per request.
     *
     * Every resolution runs up to 7 LIKE '%...%' table scans (see searchRecordByUid()), and webtrees has no
     * index on UID/_UID. Without a cap, a note with hundreds of #UID# references (written by any editor)
     * makes every visitor that opens it trigger thousands of scans (CWE-400 / CWE-770).
     * Past the cap the text is left as plain text.
     */
    private const MAX_LOOKUPS_PER_REQUEST = 50;

    /**
     * Resolved uids for the current request (a repeated #UID# costs nothing).
     * The key includes the user id, so nothing can leak between users if the PHP worker is long-running.
     *
     * @var array<string,GedcomRecord|null>
     */
    private static $cache = [];

    /** @var int Number of uids actually searched in the database in this request. */
    private static $lookups = 0;

    /** @var Tree */
    private $tree;

    /** @var UidSearchService */
    private $search_service;

    public function __construct(Tree $tree)
    {
        $this->tree = $tree;

        // Resolve UidSearchService from the container (registered globally in
        // MitalteliMiscFeaturesModule::boot() via bindInstance).
        // Fall back to direct instantiation if boot() has not run yet
        // (e.g. when MarkdownFactory is called before boot() completes).
        try {
            $this->search_service = WebtreesCompat::make(UidSearchService::class);
        } catch (\Throwable $e) {
            $this->search_service = new UidSearchService(WebtreesCompat::treeService());
        }
    }

    /**
     * The text of a link: the text after the colon, with "\#" turned into "#".
     */
    public static function linkText(?string $text): string
    {
        return $text === null ? '' : (string) preg_replace('/\\\\#/', '#', $text);
    }

    public function find(string $uid): ?GedcomRecord
    {
        // Same normalisation as firstMatchingUidRecord(): UUIDs with and without dashes share one entry.
        $key = $this->tree->id() . ':' . (string) Auth::id() . ':' .
            strtolower(substr((string) preg_replace('/[^0-9a-fA-F]/', '', $uid), 0, 32));

        if (array_key_exists($key, self::$cache)) {
            return self::$cache[$key];
        }

        if (self::$lookups >= self::MAX_LOOKUPS_PER_REQUEST) {
            return null; // Not cached: the reference is simply not turned into a link.
        }

        self::$lookups++;

        return self::$cache[$key] = $this->searchRecordByUid($uid);
    }

    /**
     * Return the first record in $collection whose raw GEDCOM contains a
     * matching "1 UID …" or "1 _UID …" line.
     *
     * _? makes the underscore optional — covers both UID and _UID tags.
     *
     * $collection is any iterable: the search methods return Illuminate\Support\Collection in webtrees 2.0 - 2.2
     * but Fisharebest\Collection\Collection in 2.3, so neither class can be named in the type declaration.
     *
     * @param iterable<GedcomRecord> $collection
     */
    private function firstMatchingUidRecord(string $uid, iterable $collection): ?GedcomRecord
    {
        // Use the first 32 hex chars as the match prefix so that a 36-char
        // searched UID also matches a 38-char Ancestry UID stored in the DB
        // (both share the same first 32 chars but differ after position 32).
        $hex     = preg_replace('/[^0-9a-fA-F]/', '', $uid);
        $prefix  = substr($hex, 0, 32);
        $pattern = '/\n1 _?UID ' . $prefix . '[0-9a-fA-F]*(?:\n|$)/i';

        foreach ($collection as $record) {
            if (preg_match($pattern, $record->gedcom())) {
                return $record;
            }
        }

        return null;
    }

    private function searchRecordByUid(string $uid): ?GedcomRecord
    {
        $trees = [$this->tree];
        $terms = [$uid];

        // searchIndividuals and searchFamilies use the corrected rawGedcomFilter
        // from UidSearchService (the fix is not in the official core on any version).
        // All other search methods use paginateQuery (no rawGedcomFilter).
        $searches = [
            fn () => $this->search_service->searchIndividuals($trees, $terms),
            fn () => $this->search_service->searchFamilies($trees, $terms),
            fn () => $this->search_service->searchRepositories($trees, $terms),
            fn () => $this->search_service->searchSources($trees, $terms),
            fn () => $this->search_service->searchNotes($trees, $terms),
            fn () => $this->search_service->searchLocations($trees, $terms),
            fn () => $this->search_service->searchMedia($trees, $terms),
        ];

        foreach ($searches as $search) {
            $record = $this->firstMatchingUidRecord($uid, $search());

            if ($record !== null) {
                return $record;
            }
        }

        return null;
    }
}
