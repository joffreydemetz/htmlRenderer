<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer;

use JDZ\Renderer\Contract\RenderableInterface;

/**
 * Base of everything a template renders. A subclass sets $renderer, the name of
 * the template that renders it.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
abstract class Renderable implements RenderableInterface
{
  protected string $renderer;
  protected array $dataAttrs = [];
  protected array $ariaAttrs = [];
  protected array $styles = [];

  /**
   * {@inheritDoc}
   */
  public function getDataAttr(string $key): mixed
  {
    return $this->dataAttrs[$key] ?? null;
  }

  /**
   * {@inheritDoc}
   */
  public function addDataAttr(string $key, mixed $value): static
  {
    $this->dataAttrs[$key] = $value;
    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function removeDataAttr(string $key): static
  {
    unset($this->dataAttrs[$key]);
    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function getAriaAttr(string $key): mixed
  {
    return $this->ariaAttrs[$key] ?? null;
  }

  /**
   * {@inheritDoc}
   */
  public function addAriaAttr(string $key, mixed $value): static
  {
    $this->ariaAttrs[$key] = $value;
    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function removeAriaAttr(string $key): static
  {
    unset($this->ariaAttrs[$key]);
    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function addStyles(array|string $styles): static
  {
    if (!is_array($styles)) {
      $styles = preg_split('/\s+/', trim($styles), -1, \PREG_SPLIT_NO_EMPTY);
    }
    foreach ($styles as $style) {
      if ('' !== $style) {
        $this->addStyle($style);
      }
    }
    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function addStyle(string $style): static
  {
    if (!in_array($style, $this->styles, true)) {
      $this->styles[] = $style;
    }
    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function removeStyle(string $style): static
  {
    if (false !== ($k = array_search($style, $this->styles, true))) {
      unset($this->styles[$k]);
    }
    return $this;
  }

  /**
   * {@inheritDoc}
   *
   * @throws \LogicException when the subclass did not set $renderer
   */
  public function toData(): array
  {
    if (!isset($this->renderer)) {
      throw new \LogicException(static::class . ' must set $renderer, the name of the template that renders it');
    }

    $data = [];

    $data['renderer'] = $this->renderer;
    $data['attrs'] = $this->renderAttrs();

    return $data;
  }

  /**
   * The HTML attributes: class, then data-*, then aria-*.
   */
  protected function renderAttrs(): array
  {
    $attrs = [];

    if ($this->styles) {
      $this->styles = array_unique($this->styles);
      $attrs['class'] = implode(' ', $this->styles);
    }

    if ($this->dataAttrs) {
      foreach ($this->dataAttrs as $key => $value) {
        $attrs['data-' . $key] = $value;
      }
    }

    if ($this->ariaAttrs) {
      foreach ($this->ariaAttrs as $key => $value) {
        $attrs['aria-' . $key] = $value;
      }
    }

    return $attrs;
  }
}
