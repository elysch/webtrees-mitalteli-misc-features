<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\CommonMark;

use Fisharebest\Webtrees\Tree;
use League\CommonMark\ConfigurableEnvironmentInterface;
use League\CommonMark\Extension\ExtensionInterface;

/**
 * The UidExtension for league/commonmark 1.x (webtrees 2.0).
 */
class UidExtensionLegacy implements ExtensionInterface
{
    /** @var Tree */
    private $tree;

    public function __construct(Tree $tree)
    {
        $this->tree = $tree;
    }

    public function register(ConfigurableEnvironmentInterface $environment): void
    {
        $environment
            ->addInlineParser(new UidParserLegacy($this->tree))
            ->addInlineRenderer(UidNodeLegacy::class, new UidRendererLegacy());
    }
}
