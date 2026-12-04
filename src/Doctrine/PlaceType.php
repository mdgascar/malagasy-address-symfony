<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Doctrine;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\InvalidType;
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
use Doctrine\DBAL\Types\Type;
use Mdgascar\MalagasyAddress\MalagasyAddressException;
use Mdgascar\MalagasyAddress\Places\Generated\Divisions;
use Mdgascar\MalagasyAddress\Places\Place;
use Mdgascar\MalagasyAddress\Places\Places;

/**
 * The `mg_place` column type: a `Place` stored as its code (`MG11102`), read back with its parents.
 *
 * Example: `#[ORM\Column(type: 'mg_place')] private ?Place $commune = null;`
 */
final class PlaceType extends Type
{
    public const string NAME = 'mg_place';

    /**
     * @param array<string, mixed> $column
     */
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getStringTypeDeclarationSQL($column + ['length' => Divisions::FOKONTANY_CODE_LENGTH]);
    }

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?Place
    {
        if ($value === null) {
            return null;
        }
        if (!\is_string($value)) {
            throw ValueNotConvertible::new($value, Place::class);
        }
        try {
            return Places::find($value);
        } catch (MalagasyAddressException $exception) {
            throw ValueNotConvertible::new($value, Place::class, null, $exception);
        }
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        return match (true) {
            $value === null => null,
            $value instanceof Place => $value->code,
            default => throw InvalidType::new($value, self::NAME, ['null', Place::class]),
        };
    }
}
