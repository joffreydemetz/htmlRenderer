<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer;

use JDZ\Renderer\Contract\NameableInterface;
use JDZ\Renderer\Contract\PositionableInterface;
use JDZ\Renderer\Renderable;

/**
 * A renderable with a name and a position, the unit of an ElementsTrait container.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
abstract class Element extends Renderable implements NameableInterface, PositionableInterface
{
  use \JDZ\Renderer\NamedElementTrait,
    \JDZ\Renderer\PositionedElementTrait;

  /**
   * A copy starts unpositioned.
   */
  public function __clone()
  {
    $this->position = 0;
  }

  /**
   * {@inheritDoc}
   *
   * Adds `position` when the element has one.
   */
  public function toData(): array
  {
    $data = parent::toData();

    if ($this->position) {
      $data['position'] = $this->position;
    }

    return $data;
  }
}
