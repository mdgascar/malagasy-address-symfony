<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Twig;

use Mdgascar\MalagasyAddress\Places\Place;
use Mdgascar\MalagasyAddress\Places\Places;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * The `mg_place` filter. It takes the place or the code an app usually has at hand, and prints `''`
 * for `null`.
 *
 * An unknown or badly written code throws `MalagasyAddressException`, like the core: a wrong value
 * in a template is a bug to see, not text to hide.
 */
final class MalagasyAddressTwigExtension extends AbstractExtension
{
    private const string NOTHING = '';

    public function getFilters(): array
    {
        return [new TwigFilter('mg_place', $this->place(...))];
    }

    /**
     * `{{ user.commune|mg_place }}` prints `Ankadinandriana, Antananarivo Avaradrano, Analamanga`.
     */
    public function place(Place|string|null $place): string
    {
        return $place === null ? self::NOTHING : Places::format($place instanceof Place ? $place->code : $place);
    }
}
