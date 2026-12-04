<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Tests;

use Mdgascar\MalagasyAddress\Places\PlaceLevel;
use Mdgascar\MalagasyAddressBundle\Validator\MalagasyPlace;
use Mdgascar\MalagasyAddressBundle\Validator\MalagasyPlaceValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Translation\LocaleSwitcher;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class PlaceValidatorTest extends KernelTestCase
{
    private const string REGION_CODE = 'MG11';
    private const string COMMUNE_CODE = 'MG11102430';
    private const string DISTRICT_CODE = 'MG11102';
    private const string OTHER_DISTRICT_CODE = 'MG11103';
    private const string WITHIN_MESSAGE = 'This value is not a valid code of a Malagasy place inside the chosen area.';
    private const string WITHIN_MESSAGE_FR = 'Cette valeur n\'est pas un code de lieu malgache valide dans la zone choisie.';
    private const string UNKNOWN_PLACE_CODE = 'MG99';
    private const string NOT_A_CODE = 'abc';
    private const string CUSTOM_MESSAGE = 'Pick a real place.';
    private const string FRENCH = 'fr';

    /**
     * @return iterable<string, array{MalagasyPlace, mixed, bool}>
     */
    public static function cases(): iterable
    {
        yield 'place, region' => [new MalagasyPlace(), self::REGION_CODE, true];
        yield 'place, commune' => [new MalagasyPlace(), self::COMMUNE_CODE, true];
        yield 'place, unknown code' => [new MalagasyPlace(), self::UNKNOWN_PLACE_CODE, false];
        yield 'place, not text' => [new MalagasyPlace(), [self::REGION_CODE], false];
        yield 'place, null' => [new MalagasyPlace(), null, true];
        yield 'place, empty' => [new MalagasyPlace(), '', true];
        yield 'commune, a commune' => [new MalagasyPlace(level: PlaceLevel::Commune), self::COMMUNE_CODE, true];
        yield 'commune, a region' => [new MalagasyPlace(level: PlaceLevel::Commune), self::REGION_CODE, false];
        yield 'within, its commune' => [new MalagasyPlace(level: PlaceLevel::Commune, within: self::DISTRICT_CODE), self::COMMUNE_CODE, true];
        yield 'within any level, its commune' => [new MalagasyPlace(within: self::DISTRICT_CODE), self::COMMUNE_CODE, true];
        yield 'within, the place itself' => [new MalagasyPlace(within: self::DISTRICT_CODE), self::DISTRICT_CODE, false];
        yield 'within, a region' => [new MalagasyPlace(within: self::DISTRICT_CODE), self::REGION_CODE, false];
        yield 'within, another district' => [new MalagasyPlace(within: self::OTHER_DISTRICT_CODE), self::COMMUNE_CODE, false];
        yield 'within, null' => [new MalagasyPlace(within: self::DISTRICT_CODE), null, true];
    }

    /**
     * @return iterable<string, array{PlaceLevel, string}>
     */
    public static function levelMessages(): iterable
    {
        foreach (PlaceLevel::cases() as $level) {
            yield $level->value => [$level, \sprintf('This value is not a valid code of a Malagasy %s.', $level->value)];
        }
    }

    /**
     * @return iterable<string, array{MalagasyPlace, string}>
     */
    public static function frenchMessages(): iterable
    {
        yield 'place' => [new MalagasyPlace(), 'Cette valeur n\'est pas un code de lieu malgache valide.'];
        yield 'commune' => [new MalagasyPlace(level: PlaceLevel::Commune), 'Cette valeur n\'est pas un code de commune malgache valide.'];
    }

    #[DataProvider('cases')]
    public function testTheConstraintPassesOrFails(MalagasyPlace $constraint, mixed $value, bool $passes): void
    {
        self::assertSame($passes, $this->validate($value, $constraint)->count() === 0);
    }

    public function testAPlaceOfTheWrongLevelHasItsOwnMessageAndCode(): void
    {
        $violation = $this->validate(self::REGION_CODE, new MalagasyPlace(level: PlaceLevel::Commune))->get(0);

        self::assertSame('This value is not a valid code of a Malagasy commune.', $violation->getMessage());
        self::assertSame(MalagasyPlace::INVALID_ERROR, $violation->getCode());
        self::assertSame('INVALID_MALAGASY_PLACE_ERROR', MalagasyPlace::getErrorName(MalagasyPlace::INVALID_ERROR));
    }

    #[DataProvider('levelMessages')]
    public function testEachLevelHasItsOwnMessage(PlaceLevel $level, string $message): void
    {
        self::assertSame($message, (new MalagasyPlace(level: $level))->messageFor($level));
    }

    public function testAPlaceOutsideTheAreaHasTheWithinMessage(): void
    {
        $violation = $this->validate(self::COMMUNE_CODE, new MalagasyPlace(within: self::OTHER_DISTRICT_CODE))->get(0);

        self::assertSame(self::WITHIN_MESSAGE, $violation->getMessage());
        self::assertSame(MalagasyPlace::INVALID_ERROR, $violation->getCode());
    }

    public function testAnUnknownCodeKeepsTheLevelMessageEvenWithAnArea(): void
    {
        $violation = $this->validate(self::UNKNOWN_PLACE_CODE, new MalagasyPlace(level: PlaceLevel::Commune, within: self::DISTRICT_CODE))->get(0);

        self::assertSame('This value is not a valid code of a Malagasy commune.', $violation->getMessage());
    }

    public function testTheWithinMessageIsTranslatedToFrench(): void
    {
        $container = $this->boot();
        $this->service($container, LocaleSwitcher::class)->setLocale(self::FRENCH);
        $violations = $this->service($container, ValidatorInterface::class)->validate(self::COMMUNE_CODE, new MalagasyPlace(within: self::OTHER_DISTRICT_CODE));

        self::assertSame(self::WITHIN_MESSAGE_FR, $violations->get(0)->getMessage());
    }

    public function testACustomMessageReplacesTheDefault(): void
    {
        $violation = $this->validate(self::NOT_A_CODE, new MalagasyPlace(message: self::CUSTOM_MESSAGE))->get(0);

        self::assertSame(self::CUSTOM_MESSAGE, $violation->getMessage());
    }

    #[DataProvider('frenchMessages')]
    public function testMessagesAreTranslatedToFrench(MalagasyPlace $constraint, string $message): void
    {
        $container = $this->boot();
        $this->service($container, LocaleSwitcher::class)->setLocale(self::FRENCH);
        $violations = $this->service($container, ValidatorInterface::class)->validate(self::NOT_A_CODE, $constraint);

        self::assertSame($message, $violations->get(0)->getMessage());
    }

    public function testTheValidatorRefusesAnotherConstraint(): void
    {
        $this->expectException(UnexpectedTypeException::class);

        (new MalagasyPlaceValidator())->validate(self::NOT_A_CODE, new NotBlank());
    }

    private function validate(mixed $value, MalagasyPlace $constraint): ConstraintViolationListInterface
    {
        return $this->service($this->boot(), ValidatorInterface::class)->validate($value, $constraint);
    }
}
