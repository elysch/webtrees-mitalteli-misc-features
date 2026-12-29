<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\CommonMark;

use League\CommonMark\ElementRendererInterface;
use League\CommonMark\Inline\Element\AbstractInline;
use League\CommonMark\Inline\Renderer\InlineRendererInterface;

/**
 * Renders a UidNodeLegacy as <a href="...">...</a> (league/commonmark 1.x, webtrees 2.0).
 *
 * The text of the link is the record's full name when there is no text or it is "FULLNAME", else the text.
 */
class UidRendererLegacy implements InlineRendererInterface
{
    /**
     * @return string
     */
    public function render(AbstractInline $inline, ElementRendererInterface $htmlRenderer)
    {
        assert($inline instanceof UidNodeLegacy);

        $text = $inline->linkText();
        $html = $text === '' || $text === 'FULLNAME' ? $inline->record()->fullName() : e($text);

        return '<a href="' . e($inline->record()->url()) . '">' . $html . '</a>';
    }
}
