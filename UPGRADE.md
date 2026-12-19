# Upgrade guide

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5** and runs on 8.6. Everything below is announced in 1.1.0, so a 1.1 install
shows you what to change before you move.

### Removed

| 1.x | 2.0.0 |
|---|---|
| `Button::setWidth()` (deprecated since 1.1.0) | a CSS class: it rendered an inline `style` |

### Changed

- **`Button::toData()` returns `icon` and `text` apart**, and `text` is plain text. In 1.x `text` was
  `'<span class="ICON"></span> TEXT'`, unescaped, so templates printed it with `|raw`. In 2.0.0 the
  template prints the icon itself and lets Twig escape the text:

  ```twig
  {# 1.x #}
  {{ button.text | raw }}
  {# 2.0.0 #}
  {% if button.icon %}<span class="{{ button.icon }}"></span> {% endif %}{{ button.text }}
  ```

  Every template that renders a `Button`, `PagerPage` or a subclass (adminUi toolbar and list buttons,
  form buttons) changes with it.
- **Exceptions**: `getElement()` / `addElement()` and `Button`'s checks throw
  `\OutOfBoundsException` / `\InvalidArgumentException` (both still `\Exception`), not a bare `\Exception`.
- **`setElementPosition()` checks its direction**: anything but `'before'` / `'after'` throws (1.x
  treated it as `'before'` since 1.1.0).
- **`Button`**: the tag is checked when set, not when rendered; `setHref(null)` / `setTarget(null)`
  clear the value.
- **`ElementableInterface`** declares `renderElements()`, which becomes public in `ElementsTrait`.
- **`final`**: `Span`, `PagerPage` and `Pager` cannot be extended (their state was private).

### Also in 2.0.0

- `declare(strict_types=1)` in every file, full parameter and return types.
- PHPUnit 13 for the package's own tests.
