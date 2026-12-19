<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer;

use JDZ\Renderer\Renderable;

/**
 * A text in a <span>: renderer `span`, `text` and `attrs`.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
class Span extends Renderable
{
  protected string $renderer = 'span';
  protected string $text = '';

  /**
   * @param string $text the text, rendered as given (escape it in the template)
   */
  public function __construct(string $text)
  {
    $this->text = $text;
  }

  /**
   * {@inheritDoc}
   *
   * Adds `text`.
   */
  public function toData(): array
  {
    $data = parent::toData();

    $data['text'] = $this->text;

    return $data;
  }
}
