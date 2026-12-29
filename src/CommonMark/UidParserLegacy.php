<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\CommonMark;

use Fisharebest\Webtrees\GedcomRecord;
use Fisharebest\Webtrees\Tree;
use League\CommonMark\Inline\Parser\InlineParserInterface;
use League\CommonMark\InlineParserContext;

/**
 * The UidParser for league/commonmark 1.x, the version that webtrees 2.0 uses (UidParser is for 2.x).
 *
 * Syntax: #<UUID>#, #<UUID>:Custom text#, #<UUID>:FULLNAME#
 */
class UidParserLegacy implements InlineParserInterface
{
    /** @var UidResolver */
    private $resolver;

    public function __construct(Tree $tree)
    {
        $this->resolver = new UidResolver($tree);
    }

    /**
     * We are only interested in text that begins with '#'.
     *
     * @return array<string>
     */
    public function getCharacters(): array
    {
        return ['#'];
    }

    public function parse(InlineParserContext $inlineContext): bool
    {
        // The cursor is on the opening '#'.  Cursor::match() searches the rest of the line, so anchor the pattern.
        $cursor         = $inlineContext->getCursor();
        $previous_state = $cursor->saveState();
        $regex          = '/' . UidResolver::PATTERN . '/';
        $matched        = $cursor->match('/^' . UidResolver::PATTERN . '/');

        if (is_string($matched) && preg_match($regex, $matched, $groups) === 1) {
            $record = $this->resolver->find($groups[1]);

            if ($record instanceof GedcomRecord) {
                $inlineContext->getContainer()->appendChild(new UidNodeLegacy($record, UidResolver::linkText($groups[2] ?? null)));

                return true;
            }
        }

        // Not a UID, or no such record: it stays plain text.
        $cursor->restoreState($previous_state);

        return false;
    }
}
