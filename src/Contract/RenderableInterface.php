<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer\Contract;

/**
 * Something a template renders: CSS classes, data-* and aria-* attributes, and toData().
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
interface RenderableInterface
{
  /**
   * The value of data-<key>, null when not set.
   */
  public function getDataAttr(string $key): mixed;

  /**
   * Sets data-<key>; the value is rendered as given (escape it in the template).
   */
  public function addDataAttr(string $key, mixed $value): static;

  /**
   * Removes data-<key>.
   */
  public function removeDataAttr(string $key): static;

  /**
   * The value of aria-<key>, null when not set.
   */
  public function getAriaAttr(string $key): mixed;

  /**
   * Sets aria-<key>.
   */
  public function addAriaAttr(string $key, mixed $value): static;

  /**
   * Removes aria-<key>.
   */
  public function removeAriaAttr(string $key): static;

  /**
   * Adds CSS classes: an array, or a string split on any whitespace. Duplicates are skipped.
   */
  public function addStyles(array|string $styles): static;

  /**
   * Adds one CSS class, unless it is already there (compared as a string).
   */
  public function addStyle(string $style): static;

  /**
   * Removes one CSS class.
   */
  public function removeStyle(string $style): static;

  /**
   * The array a template renders: at least `renderer` (the template's name) and `attrs`.
   */
  public function toData(): array;
}
