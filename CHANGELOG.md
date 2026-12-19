# Changelog

All notable changes to `jdz/htmlrenderer`. Versions follow [semver](https://semver.org/): a major drops
a PHP version or breaks an API, a minor adds or deprecates, a patch fixes.

## 1.1.0 — 2026-12-19

Compatibility release: PHP >= 8.2 kept, tested on PHP 8.2 to 8.6 with zero deprecations.

### Fixed

- `setElementPosition()`, `setElementPositionBefore()` and `setElementPositionAfter()` work in all four
  directions. Moving an element before one further down, or past the end, left it on a taken position and
  `renderElements()` dropped one of the two (the README's own example lost `save`); moving it after one
  further up did nothing. Every move now renumbers the elements 1, 2, 3… in the displayed order.
- `Pager::toData()` gives the same data every time: it rendered the pages themselves, so a second call gave
  the previous and next links the class `active`. `Pager::load()` called again replaces the list instead of
  adding to it (both pages stayed active).
- `addStyles()` splits on any whitespace (`'a  b'` stored an empty class); `addStyle()` / `removeStyle()`
  compare class names as strings (`'1'` and `'01'` were the same class).
- A `Button` rendered with the `button` tag keeps its href for a later `setTag('a')` (rendering erased it).
- A `Renderable` subclass without `$renderer` throws a `\LogicException` naming it, instead of an
  uninitialized-property `Error`.

### Deprecated

- `Button::setWidth()`: it renders an inline `style`; use a CSS class. Removed in 2.0.0.

### Documented

- Docblocks on every class, interface and method, with their `@throws`.
- README: the real key order of `toData()`, the `href="#"` of a page without URL, the pager's folded pages,
  `PagerPage`, the button setters, the `Contract\` interfaces, and that a button's `text` is not escaped.
- What 2.0.0 changes: [UPGRADE.md](UPGRADE.md).

### Other

- `examples/` (was `example/`), like the other packages; composer description; `failOnDeprecation` in
  `phpunit.xml`.

## 1.0.6 — 2026-10-10

- A pager page outside the list is its nearest end (`toData()` threw); a target given with its underscore
  is not doubled (`'_blank'` rendered `__blank`).

## 1.0.5 — 2026-04-09

- Examples, README and unit tests.

## 1.0.4 — 2026-02-15

- Parameter and return types; the `Contract\` interfaces.

## 1.0.0 – 1.0.3 — 2025-03-12

- First releases.
