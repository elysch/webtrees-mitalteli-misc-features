<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures;

use Fisharebest\Webtrees\Services\SearchService;
use Fisharebest\Webtrees\Webtrees;
use ReflectionMethod;
use Throwable;

/**
 * Compatibility helper for webtrees 2.0 / 2.1 / 2.2 / 2.3+.
 *
 * Breaking changes between versions:
 *
 * 2.0 → 2.1
 *   - GedcomImportService constructor gained no new required parameters.
 *   - app() helper available.
 *
 * 2.1 → 2.2
 *   - app() global helper REMOVED.
 *     Replacement: Registry::container()->get(Foo::class)
 *   - Registry::container() returns Fisharebest\Webtrees\Container, a simple
 *     PSR-11 implementation. get() returns a previously registered entry or,
 *     if there is none, builds (and caches!) the class by reflecting on its
 *     constructor.
 *   - Gedcom::REGEX_UID and corrected rawGedcomFilter NOT in official core.
 *     UidSearchService is still needed on all versions.
 *
 * 2.2 → 2.3
 *   - The route targets of the search pages are no longer request handlers
 *     (Http\RequestHandlers\SearchAdvancedPage / SearchAdvancedAction / SearchGeneralPage /
 *     SearchGeneralAction) but controllers with get() and post() methods
 *     (Http\Controllers\SearchAdvanced / SearchGeneral).  See coreSearchAdvancedClass()
 *     and coreSearchGeneralClass().
 *   - The container auto-wires (also in 2.2) and has bind(); set() is still available.
 *   - fisharebest/localization is gone (the module reads its language files itself).
 *   - I18N::comparator() was replaced by I18N::compare().
 *   - Illuminate\Support\Collection is gone: the search methods of the core return
 *     Fisharebest\Collection\Collection, a final class with a different API (array() instead of all(), no
 *     reject()...).  A class that overrides such a method must declare that return type (see
 *     Services\UidSearchService) and code must not instantiate or type-hint the Illuminate class.  See
 *     searchCollectionClass() and newCollection().
 *   - The core views that this module overrides changed (see resources/views-2.3/).
 *   - The core MarkdownFactory wraps its output in <div class="wt-markdown">; this module's factory
 *     deliberately does NOT: with the wrapper, NoteStructure (2.3) shows short notes collapsed, with a
 *     plain-text first line, so the #UID# links would only appear after expanding the note.
 *
 * Usage in this module:
 *   WebtreesCompat::make(Foo::class)              — resolve from IoC container
 *   WebtreesCompat::bindInstance($abs, $instance) — register an instance
 *   WebtreesCompat::isV22()                       — true on webtrees >= 2.2.0
 *   WebtreesCompat::isV23()                       — true on webtrees >= 2.3.0-dev
 */
class WebtreesCompat
{
    /** Collection class of the search methods of the core in webtrees 2.0 - 2.2. */
    public const ILLUMINATE_COLLECTION = 'Illuminate\\Support\\Collection';

    /** Collection class of the search methods of the core in webtrees 2.3+. */
    public const FISHAREBEST_COLLECTION = 'Fisharebest\\Collection\\Collection';

    /** @var class-string|null */
    private static $search_collection_class = null;

    /**
     * Resolve a class from the IoC container.
     *
     * @template T
     * @param class-string<T> $abstract
     * @return T
     */
    public static function make(string $abstract)
    {
        if (self::isV22()) {
            // 2.2+: app() is gone; use Registry::container()->get()
            return \Fisharebest\Webtrees\Registry::container()->get($abstract);
        }

        // 2.0 / 2.1: app() is available as a global helper
        return app($abstract);
    }

    /**
     * Register a concrete instance in the IoC container under $abstract.
     *
     * In 2.2+, Registry::container() is a PSR-11 container: get() returns the entry
     * that was set or, if there is none, builds and caches a new object.  We therefore
     * pass a ready-made instance so that the container returns exactly this object.
     *
     * In 2.1/2.0, we use app()->instance() to bind the pre-built object so
     * that the Laravel container always returns this exact instance.
     *
     * @param class-string $abstract
     * @param object       $instance
     */
    public static function bindInstance(string $abstract, object $instance): void
    {
        if (self::isV22()) {
            \Fisharebest\Webtrees\Registry::container()->set($abstract, $instance);
        } else {
            app()->instance($abstract, $instance);
        }
    }

    /**
     * Returns true when running on webtrees 2.2.0 or later.
     */
    public static function isV22(): bool
    {
        return version_compare(Webtrees::VERSION, '2.2.0', '>=');
    }

    /**
     * Returns true when running on webtrees 2.3.0 or later.
     *
     * The 2.3 development branch reports itself as "2.3.0-dev", which is the lowest 2.3 version
     * (-dev sorts before -alpha, -beta, -RC and the final release).
     */
    public static function isV23(): bool
    {
        return version_compare(Webtrees::VERSION, '2.3.0-dev', '>=');
    }

    /**
     * Class that the core route /search-advanced resolves from the container, or null if it cannot be found.
     * It is the class whose container entry this module replaces with its own handler.
     *
     *   2.0 - 2.2: Fisharebest\Webtrees\Http\RequestHandlers\SearchAdvancedPage (GET; POST goes to SearchAdvancedAction)
     *   2.3+     : Fisharebest\Webtrees\Http\Controllers\SearchAdvanced (GET and POST)
     *
     * Looked up by existence (not by version number) because the 2.3 branch is still in development.
     *
     * @return class-string|null
     */
    public static function coreSearchAdvancedClass(): ?string
    {
        return self::firstExistingClass([
            'Fisharebest\\Webtrees\\Http\\Controllers\\SearchAdvanced',
            'Fisharebest\\Webtrees\\Http\\RequestHandlers\\SearchAdvancedPage',
        ]);
    }

    /**
     * Class that the core route /search-general resolves from the container, or null if it cannot be found.
     *
     *   2.0 - 2.2: Fisharebest\Webtrees\Http\RequestHandlers\SearchGeneralPage
     *   2.3+     : Fisharebest\Webtrees\Http\Controllers\SearchGeneral
     *
     * @return class-string|null
     */
    public static function coreSearchGeneralClass(): ?string
    {
        return self::firstExistingClass([
            'Fisharebest\\Webtrees\\Http\\Controllers\\SearchGeneral',
            'Fisharebest\\Webtrees\\Http\\RequestHandlers\\SearchGeneralPage',
        ]);
    }

    /**
     * @param array<string> $classes
     *
     * @return class-string|null
     */
    private static function firstExistingClass(array $classes): ?string
    {
        foreach ($classes as $class) {
            if (class_exists($class)) {
                return $class;
            }
        }

        return null;
    }

    /**
     * Collection class that the core search methods (SearchService::searchFamilies() etc.) return.
     *
     * It is read from the declared return type of the core method instead of from a version number, because
     * the 2.3 branch is still in development, and because it is exactly this type that an overriding method has
     * to declare.  Falls back on the version number if the reflection fails.
     *
     * @return class-string
     */
    public static function searchCollectionClass(): string
    {
        if (self::$search_collection_class === null) {
            $class = null;

            try {
                $type = (new ReflectionMethod(SearchService::class, 'searchFamilies'))->getReturnType();

                if ($type !== null && method_exists($type, 'getName')) {
                    $class = ltrim((string) $type->getName(), '\\');
                }
            } catch (Throwable $e) {
                $class = null;
            }

            if ($class !== self::ILLUMINATE_COLLECTION && $class !== self::FISHAREBEST_COLLECTION) {
                $class = self::isV23() ? self::FISHAREBEST_COLLECTION : self::ILLUMINATE_COLLECTION;
            }

            self::$search_collection_class = $class;
        }

        return self::$search_collection_class;
    }

    /**
     * Create a collection of the class that this webtrees version uses.
     *
     * @param array<mixed> $items
     *
     * @return object
     */
    public static function newCollection(array $items = []): object
    {
        $class = self::searchCollectionClass();

        return new $class($items);
    }
}
