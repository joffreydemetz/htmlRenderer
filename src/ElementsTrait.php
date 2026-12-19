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
 * Implements ElementableInterface: a container of named elements, rendered in position order.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
trait ElementsTrait
{
  protected array $elements = [];
  protected int $currentPosition = 0;

  /**
   * {@inheritDoc}
   */
  public function getElements(): array
  {
    return $this->elements;
  }

  /**
   * {@inheritDoc}
   */
  public function getElement(string $name): Element
  {
    if (false === $this->hasElement($name)) {
      throw new \Exception('Element ' . $name . ' not found');
    }
    return $this->elements[$name];
  }

  /**
   * {@inheritDoc}
   */
  public function hasElement(string $name): bool
  {
    return isset($this->elements[$name]);
  }

  /**
   * {@inheritDoc}
   */
  public function removeElement(string $name): static
  {
    unset($this->elements[$name]);
    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function addElement(Element $element): Element
  {
    $name = $element->getName();

    if (true === $this->hasElement($name)) {
      throw new \Exception('Element ' . $name . ' already exists');
    }

    $element->setPosition(++$this->currentPosition);

    $this->elements[$name] = $element;

    return $this->elements[$name];
  }

  /**
   * {@inheritDoc}
   */
  public function setElementPosition(string $positionElementName, int|string $position, string $direction = 'before'): static
  {
    $moved = $this->getElement($positionElementName);

    // the displayed order (as renderElements()): by position, the unpositioned ones last
    $others = array_values(array_filter($this->elements, fn(Element $element) => $element !== $moved));
    usort($others, fn(Element $a, Element $b) => [0 === $a->getPosition(), $a->getPosition()] <=> [0 === $b->getPosition(), $b->getPosition()]);

    if ('first' === $position) {
      $index = 0;
    } elseif ('last' === $position) {
      $index = count($others);
    } else {
      // before position N: after every element placed before N; after N: after every
      // element placed at N or before. Past the end is the end, before 1 is the start.
      $position = (int)$position;
      $index = count(array_filter(
        $others,
        fn(Element $element) => 0 !== $element->getPosition()
          && ('after' === $direction ? $element->getPosition() <= $position : $element->getPosition() < $position)
      ));
    }

    array_splice($others, $index, 0, [$moved]);

    $this->currentPosition = 0;
    foreach ($others as $element) {
      $element->setPosition(++$this->currentPosition);
    }

    return $this;
  }

  /**
   * {@inheritDoc}
   */
  public function setElementPositionAfter(string $positionElementName, string $offsetElementName): static
  {
    return $this->setElementPosition($positionElementName, $this->getElement($offsetElementName)->getPosition(), 'after');
  }

  /**
   * {@inheritDoc}
   */
  public function setElementPositionBefore(string $positionElementName, string $offsetElementName): static
  {
    return $this->setElementPosition($positionElementName, $this->getElement($offsetElementName)->getPosition(), 'before');
  }

  /**
   * The elements' data in display order: by position, the unpositioned ones last.
   */
  protected function renderElements(): array
  {
    $elements = [];
    $elementsNotPositionned = [];

    foreach ($this->elements as $element) {
      if (0 === $element->getPosition()) {
        $elementsNotPositionned[] = $element->toData();
        continue;
      }
      $elements[$element->getPosition()] = $element->toData();
    }

    ksort($elements);

    return array_merge(array_values($elements), array_values($elementsNotPositionned));
  }
}
