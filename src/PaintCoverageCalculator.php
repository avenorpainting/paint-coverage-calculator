<?php
declare(strict_types=1);
namespace AvenorPainting\PaintCoverage;
use InvalidArgumentException;
/** Estimate paint needed from area, coverage rate and coats. */
final class PaintCoverageCalculator
{
    public function litresNeeded(float $areaSqMetres, float $coverageSqMetresPerLitre = 10.0, int $coats = 2, float $wastePercent = 10.0): float
    {
        if ($areaSqMetres < 0 || $coverageSqMetresPerLitre <= 0 || $coats < 1 || $wastePercent < 0) {
            throw new InvalidArgumentException('Area and waste must not be negative; coverage and coats must be positive.');
        }
        return round(($areaSqMetres / $coverageSqMetresPerLitre) * $coats * (1 + $wastePercent / 100), 2);
    }
    public function wallArea(float $lengthMetres, float $heightMetres, float $openingsSqMetres = 0.0): float
    {
        if ($lengthMetres < 0 || $heightMetres < 0 || $openingsSqMetres < 0) {
            throw new InvalidArgumentException('Dimensions must not be negative.');
        }
        return round(max(0.0, $lengthMetres * $heightMetres - $openingsSqMetres), 2);
    }
    public function cansNeeded(float $litres, float $canSizeLitres = 3.78): int
    {
        if ($litres < 0 || $canSizeLitres <= 0) {
            throw new InvalidArgumentException('Litres must not be negative and can size must be positive.');
        }
        return (int) ceil($litres / $canSizeLitres);
    }
}
