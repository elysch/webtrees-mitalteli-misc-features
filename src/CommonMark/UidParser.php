<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\CommonMark;

use Fisharebest\Webtrees\GedcomRecord;
use Fisharebest\Webtrees\Tree;
use League\CommonMark\Parser\Inline\InlineParserInterface;
use League\CommonMark\Parser\Inline\InlineParserMatch;
use League\CommonMark\Parser\InlineParserContext;

/**
 * Inline parser: finds #UUID# and #UUID:text# references and resolves them
 * to GedcomRecord hyperlinks.
 *
 * Syntax:
 *   #<UUID>#               → link using the record's full name
 *   #<UUID>:Custom text#   → link with custom text
 *   #<UUID>:FULLNAME#      → explicit alias for the record's full name
 *
 * Version compatibility (2.0 / 2.1 / 2.2+):
 *   Gedcom::REGEX_UID and the corrected rawGedcomFilter exist only in the
 *   custom patch — they were never merged into the official webtrees core.
 *   UidSearchService is therefore used on all versions.
 */
class UidParser implements InlineParserInterface
{
    /** @var UidResolver */
    private $resolver;

    public function __construct(Tree $tree)
    {
        $this->resolver = new UidResolver($tree);
    }

    /**
     * Match #<UID># or #<UID>:text#
     * Regex taken verbatim from the original patch (GedcomUid::REGEX_UID
     * replaces Gedcom::REGEX_UID which does not exist in 2.1.25 core).
     */
    public function getMatchDefinition(): InlineParserMatch
    {
        return InlineParserMatch::regex(UidResolver::PATTERN);
    }

    public function parse(InlineParserContext $inlineContext): bool
    {
        $subm     = $inlineContext->getSubMatches();
        $uid      = $subm[0];
        $linkText = UidResolver::linkText($subm[1] ?? null);

        $record = $this->resolver->find($uid);

        if (!$record instanceof GedcomRecord) {
            return false;
        }

        $inlineContext->getCursor()->advanceBy($inlineContext->getFullMatchLength());
        $inlineContext->getContainer()->appendChild(new UidNode($record, $linkText));

        return true;
    }
}
