<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer\Contract;

/**
 * An element with a position in its container (1 first; 0 not positioned, rendered last).
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
interface PositionableInterface
{
  /**
   * The element's position, 0 when not positioned.
   */
  public function getPosition(): int;

  /**
   * Sets the element's position.
   */
  public function setPosition(int $position): static;
}
