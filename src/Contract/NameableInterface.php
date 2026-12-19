<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer\Contract;

/**
 * An element with a name, unique in its container.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
interface NameableInterface
{
  /**
   * The element's name.
   */
  public function getName(): string;

  /**
   * Sets the element's name.
   */
  public function setName(string $name): static;
}
