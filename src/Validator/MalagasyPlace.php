<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddressBundle\Validator;

use Mdgascar\MalagasyAddress\Places\PlaceLevel;
use Symfony\Component\Validator\Constraint;

/**
 * The value is the code of a region, district, commune or fokontany of Madagascar (`MG11`,
 * `MG11102`, ...). Give `level` to accept only that level, e.g. a commune, and `within` to accept
 * only the places below a code, e.g. the communes of a district. `null` and `''` pass: add
 * `NotBlank` to require a value.
 *
 * Example: `#[MalagasyPlace(level: PlaceLevel::Commune, within: 'MG11102')] public ?string $commune = null;`
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
final class MalagasyPlace extends Constraint
{
    public const string INVALID_ERROR = '3a9d6f52-7c1e-4b84-8e07-5d2f9a1c6b30';

    protected const array ERROR_NAMES = [self::INVALID_ERROR => 'INVALID_MALAGASY_PLACE_ERROR'];

    public string $message = 'This value is not a valid code of a Malagasy place.';
    public string $regionMessage = 'This value is not a valid code of a Malagasy region.';
    public string $districtMessage = 'This value is not a valid code of a Malagasy district.';
    public string $communeMessage = 'This value is not a valid code of a Malagasy commune.';
    public string $fokontanyMessage = 'This value is not a valid code of a Malagasy fokontany.';
    public string $withinMessage = 'This value is not a valid code of a Malagasy place inside the chosen area.';

    /**
     * @param list<string>|null $groups
     */
    public function __construct(
        ?string $message = null,
        ?array $groups = null,
        mixed $payload = null,
        public ?PlaceLevel $level = null,
        public ?string $within = null,
    ) {
        parent::__construct(null, $groups, $payload);
        $this->message = $message ?? $this->message;
    }

    /**
     * The message for a code that is not a place of the wanted level, or not a place at all.
     */
    public function messageFor(?PlaceLevel $level): string
    {
        return match ($level) {
            PlaceLevel::Region => $this->regionMessage,
            PlaceLevel::District => $this->districtMessage,
            PlaceLevel::Commune => $this->communeMessage,
            PlaceLevel::Fokontany => $this->fokontanyMessage,
            null => $this->message,
        };
    }
}
