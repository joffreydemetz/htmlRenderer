<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Renderer;

use JDZ\Renderer\PagerPage;
use JDZ\Renderer\Renderable;

/**
 * A list of page links, with previous / next around them and the far pages folded into
 * "..." when there are more than maxPageNum.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
class Pager extends Renderable
{
  protected string $renderer = 'pager';

  private int $maxPageNum;
  private ?int $currentPageNum = null;
  private ?string $baseUrl = null;
  private string $prevSymbol = '«';
  private string $nextSymbol = '»';
  private string $prevText = 'Previous';
  private string $nextText = 'Next';
  private array $pages = [];

  /**
   * @param int $maxPageNum how many pages around the current one stay shown when the list
   *                        is longer than that; the others fold into "..."
   */
  public function __construct(int $maxPageNum = 10)
  {
    $this->maxPageNum = $maxPageNum;
  }

  /**
   * The previous link's text (default «); rendered as given.
   */
  public function setPrevSymbol(string $prevSymbol): static
  {
    $this->prevSymbol = $prevSymbol;
    return $this;
  }

  /**
   * The next link's text (default »); rendered as given.
   */
  public function setNextSymbol(string $nextSymbol): static
  {
    $this->nextSymbol = $nextSymbol;
    return $this;
  }

  /**
   * The previous link's tooltip (default "Previous").
   */
  public function setPrevText(string $prevText): static
  {
    $this->prevText = $prevText;
    return $this;
  }

  /**
   * The next link's tooltip (default "Next").
   */
  public function setNextText(string $nextText): static
  {
    $this->nextText = $nextText;
    return $this;
  }

  /**
   * Builds the pages 1 to $nbPages, $page being the current one (clamped to the list).
   * Loading again replaces the list.
   *
   * @param string $baseUrl the list's URL: each page links to it with ?page=N (&page=N when it
   *                        has a query already); without it, each page gets data-page="N"
   */
  public function load(int $nbPages, int $page, string $baseUrl = ''): static
  {
    // a page outside the list is its nearest end (one beyond the last made toData() throw)
    $this->currentPageNum = max(1, min($page, max(1, $nbPages)));
    $this->baseUrl = $baseUrl;
    // a pager loaded twice shows the second list only
    $this->pages = [];
    for ($i = 1; $i <= $nbPages; $i++) {
      $this->pages[$i] = new PagerPage((string)$i);
    }

    if (isset($this->pages[$this->currentPageNum])) {
      $this->pages[$this->currentPageNum]->withActive();
    }

    if ($nbPages > $this->maxPageNum + 1) {
      /*
       * 1 2 3 4 5 6 7 8 9 10 11 12 13 14 15 16 17 18 19 20 21 22 23 24 25 26 27 28
       * .................... ** ** ** ** ** __ ** ** ** ** ** ....................
       * currentPage = 16;
       * maxPageNum  = 16;
       * startI = currentPage - (maxPageNum/2) = 11;
       * endI   = currentPage + (maxPageNum/2) = 21;
       */
      $startI = $this->currentPageNum - ($this->maxPageNum / 2);
      $endI = $this->currentPageNum + ($this->maxPageNum / 2);
      if ($startI < 0) {
        $endI = $endI + abs($startI);
        $startI = 0;
      }

      foreach ($this->pages as $pagerPage) {
        $show = true;
        if ($pagerPage->getPage() < $startI) {
          $show = false;
        } elseif ($pagerPage->getPage() > $endI) {
          $show = false;
        }

        if (false === $show) {
          $pagerPage
            ->withDisabled()
            ->withHidden()
            ->setText('...');

          if (1 === $pagerPage->getPage() || $nbPages === $pagerPage->getPage()) {
            // show first & last page holding the dots
            $pagerPage->withHidden(false);
          }
        }
      }
    }

    return $this;
  }

  /**
   * One page of the list.
   *
   * @throws \RuntimeException when the page is not in the list
   */
  public function getPage(int $page): PagerPage
  {
    if (!isset($this->pages[$page])) {
      throw new \RuntimeException('Page ' . $page . ' not found');
    }

    return $this->pages[$page];
  }

  /**
   * Adds a page to the list (or returns the one already there).
   */
  public function addPage(int $page): PagerPage
  {
    if (!isset($this->pages[$page])) {
      $this->pages[$page] = new PagerPage((string)$page);
    }

    return $this->getPage($page);
  }

  /**
   * Removes a page from the list.
   */
  public function removePage(int $page): static
  {
    unset($this->pages[$page]);
    return $this;
  }

  /**
   * {@inheritDoc}
   *
   * Adds `pages`: previous, the pages, next; empty with fewer than two pages. Each call gives
   * the same data: the pages are rendered from copies.
   */
  public function toData(): array
  {
    $data = parent::toData();

    $data['pages'] = $this->renderPages();

    return $data;
  }

  /**
   * The pages' data: previous, the pages, next.
   */
  protected function renderPages(): array
  {
    $pages = [];

    if (null === $this->currentPageNum || $this->currentPageNum < 1) {
      $this->currentPageNum = 1;
    }

    if (count($this->pages) > 1) {
      // render copies: the pages stay as loaded, so toData() gives the same data every time
      $current = clone $this->getPage($this->currentPageNum);

      ksort($this->pages);
      $_pages = array_map(fn(PagerPage $page) => clone $page, array_values($this->pages));

      $previous = clone $current;
      $previous->withActive(false);
      $previous->setPage($this->currentPageNum - 1);
      $previous->setText($this->prevSymbol);
      $previous->addStyle('prev');
      if (1 === $current->getPage()) {
        $previous->withDisabled();
        $previous->setTip('');
      } else {
        $previous->setTip($this->prevText);
      }
      array_unshift($_pages, $previous);

      $next = clone $current;
      $next->withActive(false);
      $next->setPage($this->currentPageNum + 1);
      $next->setText($this->nextSymbol);
      $next->addStyle('next');
      if ($this->currentPageNum === count($this->pages)) {
        $next->withDisabled();
        $next->setTip('');
      } else {
        $next->setTip($this->nextText);
      }
      $_pages[] = $next;

      foreach ($_pages as $page) {
        if ($this->baseUrl) {
          $page->setHref($this->baseUrl . (false !== strpos($this->baseUrl, '?') ? '&' : '?') . 'page=' . $page->getPage());
        } else {
          $page->addDataAttr('page', $page->getPage());
        }
        $pages[] = $page->toData();
      }
    }

    return $pages;
  }
}
