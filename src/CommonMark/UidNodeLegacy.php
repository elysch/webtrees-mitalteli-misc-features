<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\CommonMark;

use Fisharebest\Webtrees\GedcomRecord;
use League\CommonMark\Inline\Element\AbstractInline;

/**
 * The UidNode for league/commonmark 1.x (webtrees 2.0).
 */
class UidNodeLegacy extends AbstractInline
{
    /** @var GedcomRecord */
    private $record;

    /** @var string */
    private $linkText;

    public function __construct(GedcomRecord $record, string $linkText)
    {
        $this->record   = $record;
        $this->linkText = $linkText;
    }

    public function record(): GedcomRecord
    {
        return $this->record;
    }

    public function linkText(): string
    {
        return $this->linkText;
    }
}
