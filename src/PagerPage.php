<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer;

use JDZ\Renderer\Button;

/**
 * One page link of a Pager: a Button whose name and text are the page number.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
class PagerPage extends Button
{
  // protected string $renderer = 'pager.page';
  private int $page;
  private bool $active = false;
  private bool $disabled = false;
  private bool $hidden = false;

  /**
   * @param string $name the page number, as a string: the button's name and text
   */
  public function __construct(string $name, string $tag = 'a', ?string $href = null, ?string $target = null)
  {
    parent::__construct($name, $tag, $href, $target);

    $this->text = $name;
    $this->page = (int)$name;
  }

  /**
   * Marks the current page: class `active`.
   */
  public function withActive(bool $active = true): static
  {
    $this->active = $active;
    return $this;
  }

  /**
   * Marks a page that cannot be followed: class `disabled` (unless active).
   */
  public function withDisabled(bool $disabled = true): static
  {
    $this->disabled = $disabled;
    return $this;
  }

  /**
   * Marks a page folded into "...": class `hidden` (unless active).
   */
  public function withHidden(bool $hidden = true): static
  {
    $this->hidden = $hidden;
    return $this;
  }

  /**
   * The page number.
   */
  public function getPage(): int
  {
    return $this->page;
  }

  /**
   * Sets the page number (the text is not changed).
   */
  public function setPage(int $page): static
  {
    $this->page = $page;
    return $this;
  }

  /**
   * {@inheritDoc}
   *
   * Adds the state class (`active`, else `hidden`, else `disabled`) and, without a URL,
   * data-page.
   */
  public function toData(): array
  {
    if (true === $this->active) {
      $this->addStyle('active');
    } elseif (true === $this->hidden) {
      $this->addStyle('hidden');
    } elseif (true === $this->disabled) {
      $this->addStyle('disabled');
    }

    if (!$this->href) {
      $this->addDataAttr('page', $this->page);
    }

    $data = parent::toData();

    return $data;
  }
}
