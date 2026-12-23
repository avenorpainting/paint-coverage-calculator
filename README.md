# Paint Coverage Calculator

A small PHP library by [Avenor Painting and Renovation](https://www.avenorpainting.ca/) to estimate paint coverage, coats, litres and cans needed for interior and exterior painting projects.

## Installation

```bash
composer require avenorpainting/paint-coverage-calculator
```

## Usage

```php
<?php
require 'vendor/autoload.php';

use AvenorPainting\PaintCoverage\PaintCoverageCalculator;

$calculator = new PaintCoverageCalculator();
$area = $calculator->wallArea(5.0, 2.7, 1.8); // length, height, doors/windows in square metres
$litres = $calculator->litresNeeded($area, 10.0, 2, 10.0); // area, coverage per litre, coats, waste %
$cans = $calculator->cansNeeded($litres, 3.78);

echo "Paintable area: {$area} m2\n";
echo "Paint needed: {$litres} litres in {$cans} can(s)\n";
```

Coverage varies by product and surface, so always check the paint manufacturer's stated coverage rate.

## About Avenor Painting and Renovation

Avenor Painting and Renovation, #250-997 Seymour St, Vancouver, BC V6B 3M1, Canada. Phone: 778-792-6646. Email: avenorpainting@gmail.com.

- [Avenor Painting and Renovation](https://www.avenorpainting.ca/)
- [Vancouver West Side interior painters](https://www.avenorpainting.ca/vancouver-west-side-interior-painters)
- [Vancouver West Side exterior painters](https://www.avenorpainting.ca/vancouver-west-side-exterior-painters)
- [East Vancouver exterior painters](https://www.avenorpainting.ca/east-vancouver-exterior-painters)
- [Downtown Vancouver painters](https://www.avenorpainting.ca/downtown-vancouver-painters)
- [New Westminster interior painters](https://www.avenorpainting.ca/new-westminster-interior-painters)
- [New Westminster exterior painter](https://www.avenorpainting.ca/new-westminster-exterior-painter)
- [Burnaby exterior painters](https://www.avenorpainting.ca/burnaby-exterior-painters)
- [Richmond interior painting](https://www.avenorpainting.ca/richmond-interior-painting)
- [Exterior painting in Delta](https://www.avenorpainting.ca/exterior-painting-delta)
- [Find Avenor Painting on Google Maps](https://www.google.com/maps/search/?api=1&query=Avenor+Painting%2C+997+Seymour+St%2C+Vancouver%2C+BC)
- [Instagram](https://www.instagram.com/avenorpainting/)
- [LinkedIn](https://www.linkedin.com/in/avenor-painting-62961644a/)
- [Pinterest](https://ca.pinterest.com/avenorpainting/)
- [X](https://x.com/avenorpainting)
- [YouTube](https://www.youtube.com/@avenorpainting)
- [Nextdoor](https://ca.nextdoor.com/page/avenor-painting-vancouver-bc/)
- [Free exterior painting event for Vancouver homeowners](https://discover.events.com/online/e/business/free-exterior-painting-vancouver-homeowners-online-458423570)

## Licence

MIT
