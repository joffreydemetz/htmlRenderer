<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer\Contract;

use JDZ\Renderer\Element;

/**
 * A container of named, ordered elements; ElementsTrait implements it.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
interface ElementableInterface
{
  /**
   * The elements, keyed by name, in the order they were added (not the display order).
   */
  public function getElements(): array;

  /**
   * One element by name.
   *
   * @throws \Exception when there is no element of that name
   */
  public function getElement(string $name): Element;

  /**
   * Whether an element of that name is in the container.
   */
  public function hasElement(string $name): bool;

  /**
   * Removes an element; the others keep their positions.
   */
  public function removeElement(string $name): static;

  /**
   * Adds an element at the end and returns it.
   *
   * @throws \Exception when an element of that name is already there
   */
  public function addElement(Element $element): Element;

  /**
   * Moves an element: 'first', 'last', or before / after the element at position $position
   * ($direction 'before' or 'after'; a position past the end is the end). Every element
   * is renumbered 1, 2, 3… in the displayed order.
   *
   * @throws \Exception when there is no element of that name
   */
  public function setElementPosition(string $positionElementName, int|string $position, string $direction = 'before'): static;

  /**
   * Moves an element right after another one.
   *
   * @throws \Exception when either element is missing
   */
  public function setElementPositionAfter(string $positionElementName, string $offsetElementName): static;

  /**
   * Moves an element right before another one.
   *
   * @throws \Exception when either element is missing
   */
  public function setElementPositionBefore(string $positionElementName, string $offsetElementName): static;
}
