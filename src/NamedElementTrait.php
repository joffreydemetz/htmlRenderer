<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer;

/**
 * Implements NameableInterface.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
trait NamedElementTrait
{
  protected string $name = '';

  /**
   * {@inheritDoc}
   */
  public function getName(): string
  {
    return $this->name;
  }

  /**
   * {@inheritDoc}
   */
  public function setName(string $name): static
  {
    $this->name = $name;
    return $this;
  }
}
