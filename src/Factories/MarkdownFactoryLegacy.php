<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\Factories;

use Fisharebest\Webtrees\CommonMark\CensusTableExtension;
use Fisharebest\Webtrees\CommonMark\ResponsiveTableExtension;
use Fisharebest\Webtrees\CommonMark\XrefExtension;
use Fisharebest\Webtrees\Contracts\MarkdownFactoryInterface;
use Fisharebest\Webtrees\Tree;
use League\CommonMark\Block\Element\Document;
use League\CommonMark\Block\Element\Paragraph;
use League\CommonMark\Block\Renderer\DocumentRenderer;
use League\CommonMark\Block\Renderer\ParagraphRenderer;
use League\CommonMark\CommonMarkConverter;
use League\CommonMark\Environment;
use League\CommonMark\EnvironmentInterface;
use League\CommonMark\Extension\Autolink\AutolinkExtension;
use League\CommonMark\Inline\Element\Link;
use League\CommonMark\Inline\Element\Newline;
use League\CommonMark\Inline\Parser\NewlineParser;
use League\CommonMark\Inline\Renderer\NewlineRenderer;
use League\CommonMark\Inline\Element\Text;
use League\CommonMark\Inline\Renderer\LinkRenderer;
use League\CommonMark\Inline\Renderer\TextRenderer;
use MitalteliMiscFeatures\CommonMark\UidExtensionLegacy;

/**
 * The MarkdownFactory for webtrees 2.0, whose interface returns a league/commonmark 1.x converter
 * (MarkdownFactory is for webtrees 2.1+, where it returns the HTML).
 *
 * The same as the core factory of webtrees 2.0, plus the UidExtensionLegacy (#UUID references become links) and
 * line breaks that are kept (the core factory of 2.0 renders a line break as "\n", which HTML shows as a space).
 */
class MarkdownFactoryLegacy implements MarkdownFactoryInterface
{
    /** A line break in the text of a note is a line break in the page (as in webtrees 2.1+). */
    public const BREAK = '<br />';

    /** @var bool Keep the line breaks of the text (module setting "line_breaks"); false = as the core of webtrees 2.0. */
    private $keep_line_breaks;

    public function __construct(bool $keep_line_breaks = true)
    {
        $this->keep_line_breaks = $keep_line_breaks;
    }

    /**
     * @return array<string,mixed>
     */
    protected function config(): array
    {
        return [
            'allow_unsafe_links' => false,
            'html_input'         => EnvironmentInterface::HTML_INPUT_ESCAPE,
            'renderer'           => [
                'soft_break' => $this->keep_line_breaks ? self::BREAK : "\n",
            ],
        ];
    }

    /**
     * @param Tree|null $tree
     *
     * @return CommonMarkConverter
     */
    public function autolink(Tree $tree = null): CommonMarkConverter
    {
        // Create a minimal commonmark processor - just add support for auto-links.
        $environment = new Environment();
        $environment->addBlockRenderer(Document::class, new DocumentRenderer());
        $environment->addBlockRenderer(Paragraph::class, new ParagraphRenderer());
        $environment->addInlineRenderer(Text::class, new TextRenderer());
        $environment->addInlineRenderer(Link::class, new LinkRenderer());
        $environment->addExtension(new AutolinkExtension());

        // Keep the line breaks of the text (this minimal environment would otherwise show them as spaces).
        if ($this->keep_line_breaks) {
            $environment->addInlineParser(new NewlineParser());
            $environment->addInlineRenderer(Newline::class, new NewlineRenderer());
        }

        // Optionally create links to other records.
        if ($tree instanceof Tree) {
            $environment->addExtension(new XrefExtension($tree));
            $environment->addExtension(new UidExtensionLegacy($tree));
        }

        return new CommonMarkConverter($this->config(), $environment);
    }

    /**
     * @param Tree|null $tree
     *
     * @return CommonMarkConverter
     */
    public function markdown(Tree $tree = null): CommonMarkConverter
    {
        $environment = Environment::createCommonMarkEnvironment();

        // Wrap tables so support horizontal scrolling with bootstrap.
        $environment->addExtension(new ResponsiveTableExtension());

        // Convert webtrees 1.x style census tables to commonmark format.
        $environment->addExtension(new CensusTableExtension());

        // Optionally create links to other records.
        if ($tree instanceof Tree) {
            $environment->addExtension(new XrefExtension($tree));
            $environment->addExtension(new UidExtensionLegacy($tree));
        }

        return new CommonMarkConverter($this->config(), $environment);
    }
}
