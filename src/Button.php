<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer;

use JDZ\Renderer\Element;

/**
 * A link (<a>) or a <button>: renderer `button`, with `name`, `tag`, `text` and
 * `attrs` (href and target for a link, title and the tooltip data-* for a tip).
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
class Button extends Element
{
  protected string $renderer = 'button';

  protected string $tag;
  protected ?string $href;
  protected ?string $target;
  protected string $text = '';
  protected string $tip = '';
  protected string $icon = '';
  protected int $width = 0;

  /**
   * @param string      $name   the button's name, required
   * @param string      $tag    'a' or 'button'
   * @param string|null $href   the link's URL; none or '#' gives '#'
   * @param string|null $target the link's target, with or without its underscore ('blank', '_blank')
   */
  public function __construct(string $name, string $tag = 'a', ?string $href = null, ?string $target = null)
  {
    $this->name = $name;
    $this->tag = $tag;
    $this->target = $target;
    $this->href = $href;
  }

  /**
   * 'a' or 'button', checked when rendered.
   */
  public function setTag(string $tag): static
  {
    $this->tag = $tag;
    return $this;
  }

  /**
   * The link's URL; rendered for an 'a' tag only, kept for a 'button'.
   */
  public function setHref(string $href): static
  {
    $this->href = $href;
    return $this;
  }

  /**
   * The link's target, with or without its underscore.
   */
  public function setTarget(string $target): static
  {
    $this->target = $target;
    return $this;
  }

  /**
   * A tooltip: rendered as title, with data-toggle="tooltip" and data-placement="bottom".
   */
  public function setTip(string $tip): static
  {
    $this->tip = $tip;
    return $this;
  }

  /**
   * @deprecated since 1.1.0, removed in 2.0.0: set the width with a CSS class (it renders an
   *             inline style attribute)
   */
  public function setWidth(int $width): static
  {
    $this->width = $width;
    return $this;
  }

  /**
   * CSS classes of an icon, rendered as an empty <span> before the text.
   */
  public function setIcon(string $icon): static
  {
    $this->icon = $icon;
    return $this;
  }

  /**
   * The button's text. It is not escaped: `text` holds HTML when an icon is set, so the
   * template prints it raw (2.0.0 separates the two, see UPGRADE.md).
   */
  public function setText(string $text): static
  {
    $this->text = $text;
    return $this;
  }

  /**
   * {@inheritDoc}
   *
   * Adds `name`, `tag` and `text`.
   *
   * @throws \Exception when the name is empty or the tag is neither 'a' nor 'button'
   */
  public function toData(): array
  {
    $this->validate();

    if ($this->tip) {
      $this->addDataAttr('toggle', 'tooltip');
      $this->addDataAttr('placement', 'bottom');
    }

    $data = parent::toData();

    $data['name'] = $this->name;
    $data['tag']  = $this->tag;
    $data['text'] = ('' !== $this->icon ? '<span class="' . $this->icon . '"></span> ' : '') . $this->text;

    return $data;
  }

  /**
   * Checks the name and the tag, and gives a link without URL the href '#'.
   *
   * @throws \Exception when the name is empty or the tag is neither 'a' nor 'button'
   */
  protected function validate(): void
  {
    if ('' === $this->name) {
      throw new \Exception('Button name is required');
    }

    if ('a' !== $this->tag && 'button' !== $this->tag) {
      throw new \Exception('Button tag must be "a" or "button"');
    }

    if (!$this->href || '#' === $this->href) {
      $this->href = null;
    }

    if ('a' === $this->tag) {
      if (!$this->href) {
        $this->href = '#';
      }
    }
  }

  /**
   * {@inheritDoc}
   *
   * Adds style (setWidth()), href and target for a link, title for a tip.
   */
  protected function renderAttrs(): array
  {
    $attrs = parent::renderAttrs();

    if ($this->width > 0) {
      $attrs['style'] = 'width:' . $this->width . 'px;';
    }

    if ('a' === $this->tag) {
      $attrs['href'] = $this->href;

      if ($this->target) {
        // one underscore, given or not ('_blank' rendered "__blank")
        $attrs['target'] = '_' . ltrim($this->target, '_');
      }
    }

    if ('' !== $this->tip) {
      $attrs['title'] = $this->tip;
    }

    return $attrs;
  }
}
