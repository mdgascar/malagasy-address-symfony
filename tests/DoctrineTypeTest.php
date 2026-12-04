<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Tests;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Types\Exception\InvalidType;
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
use Doctrine\DBAL\Types\Type;
use Mdgascar\MalagasyAddress\Places\Place;
use Mdgascar\MalagasyAddress\Places\PlaceLevel;
use Mdgascar\MalagasyAddress\Places\Places;
use Mdgascar\MalagasyAddressBundle\Doctrine\PlaceType;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class DoctrineTypeTest extends KernelTestCase
{
    private const string COMMUNE_CODE = 'MG11102430';
    private const string COMMUNE_NAME = 'Ankadinandriana';
    private const string UNKNOWN_CODE = 'MG99';
    private const string COLUMN_DECLARATION = 'VARCHAR(13)';
    private const int NOT_TEXT = 11102;

    private SQLitePlatform $platform;

    protected function setUp(): void
    {
        $this->service($this->boot(), Connection::class);
        $this->platform = new SQLitePlatform();
    }

    public function testTheBundleRegistersTheType(): void
    {
        self::assertInstanceOf(PlaceType::class, Type::getType(PlaceType::NAME));
    }

    public function testWithoutDoctrineTheBundleStillBoots(): void
    {
        self::assertTrue($this->boot(withDoctrine: false)->has(ValidatorInterface::class));
    }

    public function testAPlaceIsStoredAsItsCodeInAColumnThatFitsTheLongestCode(): void
    {
        $type = Type::getType(PlaceType::NAME);

        self::assertSame(self::COLUMN_DECLARATION, $type->getSQLDeclaration([], $this->platform));
        self::assertSame(self::COMMUNE_CODE, $type->convertToDatabaseValue(Places::find(self::COMMUNE_CODE), $this->platform));
        self::assertNull($type->convertToDatabaseValue(null, $this->platform));
    }

    public function testACodeIsReadBackAsAPlaceWithItsParents(): void
    {
        $place = Type::getType(PlaceType::NAME)->convertToPHPValue(self::COMMUNE_CODE, $this->platform);

        self::assertInstanceOf(Place::class, $place);
        self::assertSame(self::COMMUNE_NAME, $place->name);
        self::assertSame(PlaceLevel::Commune, $place->level);
        self::assertNull(Type::getType(PlaceType::NAME)->convertToPHPValue(null, $this->platform));
    }

    public function testAnUnknownCodeCannotBeConverted(): void
    {
        $this->expectException(ValueNotConvertible::class);

        Type::getType(PlaceType::NAME)->convertToPHPValue(self::UNKNOWN_CODE, $this->platform);
    }

    public function testANonTextValueCannotBeConverted(): void
    {
        $this->expectException(ValueNotConvertible::class);

        Type::getType(PlaceType::NAME)->convertToPHPValue(self::NOT_TEXT, $this->platform);
    }

    public function testOnlyAPlaceCanBeStored(): void
    {
        $this->expectException(InvalidType::class);

        Type::getType(PlaceType::NAME)->convertToDatabaseValue(self::COMMUNE_CODE, $this->platform);
    }
}
