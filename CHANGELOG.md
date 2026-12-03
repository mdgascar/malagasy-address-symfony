# Changelog

`mdgascar/malagasy-address-symfony` follows the version of the `mdgascar/malagasy-address` it
requires. Merging `dev` into `main` tags the version in the first heading below and creates the
GitHub release; Packagist picks up the tag.

## 0.1.0

The `MalagasyPlace` constraint for the code of a region, district, commune or fokontany, with
English and French messages, with `level` to accept one level and `within` to accept only the places
below a code. With `twig/twig`, the `mg_place` filter prints a place with its parents. With Doctrine, the `mg_place` column type
stores a place as its code. Requires
`mdgascar/malagasy-address ^0.1`.
