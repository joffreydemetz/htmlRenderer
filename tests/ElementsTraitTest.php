<?php

namespace JDZ\Renderer\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use JDZ\Renderer\Button;
use JDZ\Renderer\ElementsTrait;
use JDZ\Renderer\Contract\ElementableInterface;

class ElementsTraitTest extends TestCase
{
    private function createContainer(): object
    {
        return new class implements ElementableInterface {
            use ElementsTrait;
        };
    }

    public function testAddAndGetElement(): void
    {
        $container = $this->createContainer();
        $btn = new Button('save');
        $btn->setText('Save');

        $container->addElement($btn);

        $this->assertTrue($container->hasElement('save'));
        $this->assertSame($btn, $container->getElement('save'));
    }

    public function testAddElementAutoIncrementsPosition(): void
    {
        $container = $this->createContainer();

        $btn1 = new Button('first');
        $btn1->setText('First');
        $container->addElement($btn1);

        $btn2 = new Button('second');
        $btn2->setText('Second');
        $container->addElement($btn2);

        $this->assertEquals(1, $container->getElement('first')->getPosition());
        $this->assertEquals(2, $container->getElement('second')->getPosition());
    }

    public function testAddDuplicateNameThrows(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('already exists');

        $container = $this->createContainer();
        $container->addElement(new Button('btn'));
        $container->addElement(new Button('btn'));
    }

    public function testGetNonExistentElementThrows(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('not found');

        $container = $this->createContainer();
        $container->getElement('missing');
    }

    public function testRemoveElement(): void
    {
        $container = $this->createContainer();
        $container->addElement(new Button('btn'));

        $result = $container->removeElement('btn');

        $this->assertFalse($container->hasElement('btn'));
        $this->assertSame($container, $result);
    }

    public function testGetElements(): void
    {
        $container = $this->createContainer();
        $container->addElement(new Button('a'));
        $container->addElement(new Button('b'));

        $elements = $container->getElements();

        $this->assertCount(2, $elements);
        $this->assertArrayHasKey('a', $elements);
        $this->assertArrayHasKey('b', $elements);
    }

    public function testSetElementPositionFirst(): void
    {
        $container = $this->createContainer();
        $container->addElement(new Button('a'));
        $container->addElement(new Button('b'));
        $container->addElement(new Button('c'));

        $container->setElementPosition('c', 'first');

        $this->assertEquals(1, $container->getElement('c')->getPosition());
        $this->assertEquals(2, $container->getElement('a')->getPosition());
        $this->assertEquals(3, $container->getElement('b')->getPosition());
    }

    public function testSetElementPositionLast(): void
    {
        $container = $this->createContainer();
        $container->addElement(new Button('a'));
        $container->addElement(new Button('b'));
        $container->addElement(new Button('c'));

        $container->setElementPosition('a', 'last');

        $this->assertEquals(1, $container->getElement('b')->getPosition());
        $this->assertEquals(2, $container->getElement('c')->getPosition());
    }

    public function testSetElementPositionBefore(): void
    {
        $container = $this->createContainer();
        $container->addElement(new Button('a'));
        $container->addElement(new Button('b'));
        $container->addElement(new Button('c'));

        $container->setElementPositionBefore('c', 'b');

        $this->assertEquals(1, $container->getElement('a')->getPosition());
        $this->assertEquals(2, $container->getElement('c')->getPosition());
        $this->assertEquals(3, $container->getElement('b')->getPosition());
    }

    public function testSetElementPositionAfter(): void
    {
        $container = $this->createContainer();
        $container->addElement(new Button('a'));
        $container->addElement(new Button('b'));
        $container->addElement(new Button('c'));

        $container->setElementPositionAfter('a', 'b');

        $this->assertEquals(1, $container->getElement('b')->getPosition());
        $this->assertEquals(2, $container->getElement('a')->getPosition());
        $this->assertEquals(3, $container->getElement('c')->getPosition());
    }

    private function abc(string ...$names): object
    {
        $container = new class implements ElementableInterface {
            use ElementsTrait;

            public function rendered(): array
            {
                return array_map(fn(array $data) => $data['name'], $this->renderElements());
            }
        };
        foreach ($names ?: ['a', 'b', 'c'] as $name) {
            $container->addElement(new Button($name));
        }

        return $container;
    }

    /**
     * Before 1.1.0, moving before an anchor further down, past the end, or after an anchor
     * further up left the moved element on a taken position (renderElements() then dropped
     * one of the two) or did nothing.
     */
    public static function moves(): array
    {
        return [
            'before, anchor further down' => [fn($c) => $c->setElementPositionBefore('a', 'c'), ['b', 'a', 'c']],
            'before, anchor further up' => [fn($c) => $c->setElementPositionBefore('c', 'b'), ['a', 'c', 'b']],
            'after, anchor further down' => [fn($c) => $c->setElementPositionAfter('a', 'b'), ['b', 'a', 'c']],
            'after, anchor further up' => [fn($c) => $c->setElementPositionAfter('c', 'a'), ['a', 'c', 'b']],
            'a position past the end is the end' => [fn($c) => $c->setElementPosition('a', 5), ['b', 'c', 'a']],
            'position 1' => [fn($c) => $c->setElementPosition('b', 1), ['b', 'a', 'c']],
            'after position 3' => [fn($c) => $c->setElementPosition('b', 3, 'after'), ['a', 'c', 'b']],
            'first' => [fn($c) => $c->setElementPosition('c', 'first'), ['c', 'a', 'b']],
            'last' => [fn($c) => $c->setElementPosition('a', 'last'), ['b', 'c', 'a']],
            'before itself' => [fn($c) => $c->setElementPositionBefore('b', 'b'), ['a', 'b', 'c']],
        ];
    }

    #[DataProvider('moves')]
    public function testAMoveKeepsEveryElementAndPutsItWhereAsked(\Closure $move, array $order): void
    {
        $container = $this->abc();
        $move($container);

        $this->assertSame($order, $container->rendered());
        $positions = array_map(fn($name) => $container->getElement($name)->getPosition(), $order);
        $this->assertSame([1, 2, 3], $positions);
    }

    public function testTheReadmeSequenceKeepsTheThreeButtons(): void
    {
        $toolbar = $this->abc('save', 'cancel', 'delete');

        $toolbar->setElementPosition('delete', 'first');
        $toolbar->setElementPositionAfter('cancel', 'delete');
        $toolbar->setElementPositionBefore('save', 'cancel');

        $this->assertSame(['delete', 'save', 'cancel'], $toolbar->rendered());
    }

    public function testAMoveAfterARemovalUsesTheDisplayedOrder(): void
    {
        $container = $this->abc('a', 'b', 'c', 'd');
        $container->removeElement('b');

        $container->setElementPositionBefore('d', 'c');

        $this->assertSame(['a', 'd', 'c'], $container->rendered());
    }
}
