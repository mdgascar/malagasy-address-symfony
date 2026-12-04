<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Tests;

use Mdgascar\MalagasyAddress\Places\Places;
use Twig\Environment;
use Twig\Error\RuntimeError;

final class TwigTest extends KernelTestCase
{
    private const string COMMUNE_CODE = 'MG11102430';
    private const string COMMUNE_PATH = 'Ankadinandriana, Antananarivo Avaradrano, Analamanga';
    private const string UNKNOWN_CODE = 'MG99';
    private const string TEMPLATE = '{{ v|mg_place }}';

    public function testThePlaceFilterPrintsANameWithItsParentsFromACode(): void
    {
        self::assertSame(self::COMMUNE_PATH, $this->render(self::COMMUNE_CODE));
    }

    public function testThePlaceFilterPrintsANameWithItsParentsFromAPlace(): void
    {
        self::assertSame(self::COMMUNE_PATH, $this->render(Places::find(self::COMMUNE_CODE)));
    }

    public function testThePlaceFilterPrintsNothingForNull(): void
    {
        self::assertSame('', $this->render(null));
    }

    public function testThePlaceFilterThrowsForAnUnknownCode(): void
    {
        $this->expectException(RuntimeError::class);

        $this->render(self::UNKNOWN_CODE);
    }

    private function render(mixed $value): string
    {
        return $this->service($this->boot(), Environment::class)->createTemplate(self::TEMPLATE)->render(['v' => $value]);
    }
}
