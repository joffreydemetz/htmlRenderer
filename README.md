# HTML Renderer

Data-driven HTML element builder designed for use with template engines like Twig. Provides renderable components (buttons, pagers, spans) with attribute management, positioning, and a `toData()` method that outputs arrays ready for template consumption.

## Installation

```bash
composer require jdz/htmlrenderer
```

## Requirements

- PHP >= 8.2, tested on 8.2 to 8.6. 2.0.0 will require PHP >= 8.5: see [UPGRADE.md](UPGRADE.md).

## Usage

Every component's `toData()` returns `renderer` (the name of the template that renders it) and `attrs`
(the HTML attributes: `class`, then `data-*`, then `aria-*`, then the component's own), followed by the
component's keys. `toData()` can be called again: it gives the same data.

### Button

```php
use JDZ\Renderer\Button;

$btn = new Button('save', 'a', 'https://example.com', 'blank');
$btn->setText('Save')
    ->setIcon('fa fa-save')
    ->setTip('Save changes')
    ->addStyle('btn-primary');

$data = $btn->toData();
// [
//   'renderer' => 'button',
//   'attrs'    => [
//     'class'          => 'btn-primary',
//     'data-toggle'    => 'tooltip',
//     'data-placement' => 'bottom',
//     'href'           => 'https://example.com',
//     'target'         => '_blank',
//     'title'          => 'Save changes',
//   ],
//   'name'     => 'save',
//   'tag'      => 'a',
//   'text'     => '<span class="fa fa-save"></span> Save',
// ]
```

- `new Button($name, $tag = 'a', $href = null, $target = null)`; `setTag('a' | 'button')`, `setHref()`,
  `setTarget()` (with or without its underscore), `setTip()`, `setIcon()`, `setText()`.
- A link without URL, or with `#`, gets `href="#"`. A `button` tag renders no href and no target, and
  keeps them for a later `setTag('a')`.
- `toData()` throws `\Exception` when the name is empty or the tag is neither `a` nor `button`.
- **`text` is not escaped**: with an icon it holds HTML, so the template prints it raw. Never build a
  button's text or icon from user content. 2.0.0 returns `icon` and `text` apart and lets the template
  escape the text (see [UPGRADE.md](UPGRADE.md)).
- `setWidth()` is deprecated since 1.1.0 (removed in 2.0.0): it renders an inline `style`; use a CSS class.

### Span

```php
use JDZ\Renderer\Span;

$span = new Span('Hello World');
$span->addStyle('highlight')
     ->addDataAttr('id', 42);

$data = $span->toData();
// ['renderer' => 'span', 'attrs' => ['class' => 'highlight', 'data-id' => 42], 'text' => 'Hello World']
```

### Pager

```php
use JDZ\Renderer\Pager;

$pager = new Pager(10); // max 10 pages shown around the current one
$pager->setPrevText('Previous');
$pager->setNextText('Next');
$pager->load(25, 3, 'https://example.com/list');

$data = $pager->toData();
// ['renderer' => 'pager', 'attrs' => [...], 'pages' => [...]]
// pages: previous, the 25 pages, next. Each one is a button:
// ['renderer' => 'button', 'attrs' => ['class' => 'active', 'href' => 'https://example.com/list?page=3'],
//  'name' => '3', 'tag' => 'a', 'text' => '3']
```

- `load($nbPages, $page, $baseUrl = '')` builds the list; a page outside it is its nearest end. Loading
  again replaces the list.
- Each page links to `$baseUrl` with `?page=N` (`&page=N` when the URL has a query already). Without a base
  URL, pages get `data-page` for JavaScript handling, and `href="#"`:

  ```php
  $pager = new Pager();
  $pager->load(10, 1);
  // page 1: 'attrs' => ['class' => 'active', 'data-page' => 1, 'href' => '#']
  ```

- Classes: `active` on the current page; `prev` / `next` on the arrows, plus `disabled` on the first /
  last page; with more than `maxPageNum + 1` pages, the pages far from the current one get the text `...`
  and the class `hidden`, except the first and the last when they are far too: they keep the text `...`
  with the class `disabled`, so one `...` shows on each side.
- The arrows: `setPrevSymbol()` / `setNextSymbol()` (text, default `«` / `»`, rendered as given),
  `setPrevText()` / `setNextText()` (tooltip, default "Previous" / "Next").
- `getPage($n)` (throws `\RuntimeException` when missing), `addPage($n)`, `removePage($n)` edit the list.
  A page is a `PagerPage` (a `Button`): `withActive()`, `withDisabled()`, `withHidden()`, `getPage()`,
  `setPage()`.
- With fewer than two pages, `pages` is empty.

### Element Collection (ElementsTrait)

Manage ordered collections of elements with flexible positioning:

```php
use JDZ\Renderer\Button;
use JDZ\Renderer\Contract\ElementableInterface;
use JDZ\Renderer\ElementsTrait;

// In your toolbar/container class:
class Toolbar implements ElementableInterface {
    use ElementsTrait;
}

$toolbar = new Toolbar();
$toolbar->addElement(new Button('save'));    // position 1
$toolbar->addElement(new Button('cancel'));  // position 2
$toolbar->addElement(new Button('delete'));  // position 3

// Reposition elements
$toolbar->setElementPosition('delete', 'first');      // delete, save, cancel
$toolbar->setElementPositionAfter('cancel', 'delete'); // delete, cancel, save
$toolbar->setElementPositionBefore('save', 'cancel');  // delete, save, cancel
```

- `setElementPosition($name, $position, $direction = 'before')`: `'first'`, `'last'`, or before / after the
  element at position `$position`; a position past the end is the end. Every move renumbers the elements
  1, 2, 3… in the displayed order. (Before 1.1.0, two of the four directions lost an element or did nothing.)
  Any direction other than `after` counts as `before`; 2.0.0 refuses it.
- `setElementPositionBefore($name, $other)` / `setElementPositionAfter($name, $other)` move next to another
  element.
- `getElement()` throws `\Exception` for an unknown name, `addElement()` for a name already there.
- `renderElements()` (protected) returns the elements' data in display order, the unpositioned ones last:
  a container's `toData()` builds on it.

The contracts live in `JDZ\Renderer\Contract`: `RenderableInterface`, `NameableInterface`,
`PositionableInterface`, `ElementableInterface`.

### Attributes (Data, ARIA, Styles)

All renderable components support data attributes, ARIA attributes, and CSS classes:

```php
$btn = new Button('menu');
$btn->setText('Menu');

$btn->addDataAttr('toggle', 'dropdown');
$btn->addAriaAttr('expanded', 'false');
$btn->addStyles('btn btn-default dropdown-toggle');

$data = $btn->toData();
// attrs: ['class' => 'btn btn-default dropdown-toggle', 'data-toggle' => 'dropdown', 'aria-expanded' => 'false', 'href' => '#']
```

`addStyles()` splits a string on any whitespace and skips duplicates; class names are compared as strings.
Attribute values are not escaped: the template escapes them.

## Twig Integration

The `toData()` output is designed for Twig templates:

```twig
{# button.html.twig — text is raw: see the Button notes above #}
<{{ button.tag }}{% for key, value in button.attrs %} {{ key }}="{{ value }}"{% endfor %}>
  {{ button.text | raw }}
</{{ button.tag }}>
```

```twig
{# pager.html.twig #}
<nav>
  <ul>
    {% for page in pager.pages %}
      <li{% if page.attrs.class is defined %} class="{{ page.attrs.class }}"{% endif %}>
        <a{% for key, value in page.attrs %}{% if key != 'class' %} {{ key }}="{{ value }}"{% endif %}{% endfor %}>
          {{ page.text }}
        </a>
      </li>
    {% endfor %}
  </ul>
</nav>
```

## Examples

```bash
php examples/example.php
```

## Testing

```bash
composer test
# or
vendor/bin/phpunit
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md); what 2.0.0 changes is in [UPGRADE.md](UPGRADE.md).

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
