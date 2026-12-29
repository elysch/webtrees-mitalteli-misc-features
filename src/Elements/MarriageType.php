<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\Elements;

use Fisharebest\Webtrees\Elements\AbstractElement;
use Fisharebest\Webtrees\I18N;
use MitalteliMiscFeatures\WebtreesCompat;

/**
 * Extended MARR:TYPE element.
 *
 * Adds COHABITATION to the standard marriage types and canonicalises the
 * GEDCOM 5.5EL abbreviation RELI → RELIGIOUS.  The administrator can add more types
 * (module setting "marriage_types", see MarriageTypes).
 *
 * The values are in capitals (CIVIL) as in webtrees 2.1+; webtrees 2.0 writes them with a capital first letter
 * (Civil), so there they are written that way.
 */
class MarriageType extends AbstractElement
{
    public const VALUE_CIVIL        = 'CIVIL';
    public const VALUE_COMMON_LAW   = 'COMMON LAW';
    public const VALUE_COHABITATION = 'COHABITATION';
    public const VALUE_PARTNERS     = 'PARTNERS';
    public const VALUE_RELIGIOUS    = 'RELIGIOUS';

    /** @var array<string,string> Types added by the administrator: GEDCOM value => name */
    private $extra_types;

    /** @var bool webtrees 2.0: "Civil", not "CIVIL" */
    private $first_capital;

    /**
     * @param string                $label
     * @param array<string,string>  $extra_types
     */
    public function __construct(string $label, array $extra_types = [])
    {
        parent::__construct($label);

        $this->extra_types   = $extra_types;
        $this->first_capital = WebtreesCompat::isLegacyAdvancedSearch();
    }

    /**
     * A value as it is written in the GEDCOM file.
     */
    private function written(string $value): string
    {
        if ($this->first_capital) {
            return mb_strtoupper(mb_substr($value, 0, 1)) . mb_strtolower(mb_substr($value, 1));
        }

        return mb_strtoupper($value);
    }

    /**
     * Convert a value to a canonical form.
     * GEDCOM 5.5EL uses 'RELI' for 'Religious marriage' (RELIGIOUS).
     */
    public function canonical(string $value): string
    {
        $value = $this->written(trim(parent::canonical($value)));

        return $value === $this->written('RELI') ? $this->written(self::VALUE_RELIGIOUS) : $value;
    }

    /**
     * A list of controlled values for this element.
     *
     * @return array<int|string,string>
     */
    public function values(): array
    {
        $values = [
            ''                                             => '',
            $this->written(self::VALUE_CIVIL)              => I18N::translate('Civil marriage'),
            $this->written(self::VALUE_COMMON_LAW)         => I18N::translate('Common-law marriage'),
            $this->written(self::VALUE_COHABITATION)       => I18N::translate('Cohabitation'),
            $this->written(self::VALUE_PARTNERS)           => I18N::translate('Registered partnership'),
            $this->written(self::VALUE_RELIGIOUS)          => I18N::translate('Religious marriage'),
        ];

        foreach ($this->extra_types as $value => $name) {
            // (string): PHP turns the key "1900" into the integer 1900.
            $values[$this->written((string) $value)] = $name;
        }

        return $values;
    }
}
