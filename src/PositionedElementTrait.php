<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer;

/**
 * Implements PositionableInterface.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
trait PositionedElementTrait
{
  protected int $position = 0;

  /**
   * {@inheritDoc}
   */
  public function setPosition(int $position): static
  {
    $this->position = $position;
    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function getPosition(): int
  {
    return $this->position;
  }
}
