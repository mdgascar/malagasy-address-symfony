<p align="center"><img src="https://raw.githubusercontent.com/mdgascar/.github/main/profile/assets/mark.png" alt="md.gascar" width="72"></p>

# malagasy-address-symfony

A Symfony validation constraint, Twig filter and Doctrine type for the codes of the regions, districts, communes and fokontany of
Madagascar, on top of [mdgascar/malagasy-address](https://github.com/mdgascar/malagasy-address-php).
Symfony 7.4 and 8, PHP 8.3+.

**Docs:** [mdgascar.github.io/malagasy-docs/docs/places](https://mdgascar.github.io/malagasy-docs/docs/places/).

```sh
composer require mdgascar/malagasy-address-symfony
```

Symfony Flex enables the bundle. Without Flex, add
`Mdgascar\MalagasyAddressBundle\MalagasyAddressBundle::class => ['all' => true]` to
`config/bundles.php`.

```php
use Mdgascar\MalagasyAddress\Places\PlaceLevel;
use Mdgascar\MalagasyAddressBundle\Validator\MalagasyPlace;

final class Delivery
{
    #[MalagasyPlace(level: PlaceLevel::Commune)]
    public ?string $commune = null;

    #[MalagasyPlace]
    public ?string $place = null;
}
```

`MalagasyPlace` accepts the code of any level; give `level` to accept one, and `within` to accept only
the places below a code (`#[MalagasyPlace(level: PlaceLevel::Commune, within: 'MG11102')]`). `null`
and `''` pass: add `NotBlank` to require a value. Messages come in English and French.

With `twig/twig`, the `mg_place` filter prints a place with its parents:

```twig
{{ user.commune|mg_place }} {# Ankadinandriana, Antananarivo Avaradrano, Analamanga #}
```

It takes a code or a `Place`, prints nothing for `null`, and throws for a code that is not a place.

With Doctrine, the `mg_place` column type stores a place as its code and reads it back as a `Place`
with its parents:

```php
#[ORM\Column(type: 'mg_place')]
private ?Place $commune = null;
```

## Data and licence

The code is MIT. The place data comes from the OCHA COD-AB for Madagascar (CC BY-IGO): see the
`NOTICE` of [malagasy-address-php](https://github.com/mdgascar/malagasy-address-php).

## Contributing

See [CONTRIBUTING.md](.github/CONTRIBUTING.md).

## License

[MIT](LICENSE)
