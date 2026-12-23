<?php

use PHPUnit\Framework\TestCase;
use Stringer\Stringer;

/**
 * Stringer Test Class.
 */
class StringerTest extends TestCase
{
    /**
     * @var Stringer $stringer
     */
    private $stringer;

    /**
     * Stringer Test Class Set Up.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->stringer = new Stringer();
    }

    /**
     * Test capitalize a text.
     *
     * @return void
     */
    public function testCapitalize()
    {
        $this->assertEquals('ABC', $this->stringer->capitalize('abc'));
    }

    /**
     * Test lowerize a text.
     *
     * @return void
     */
    public function testLowerize()
    {
        $this->assertEquals('abc', $this->stringer->lowerize('ABC'));
    }

    /**
     * Test titleize a text.
     *
     * @return void
     */
    public function testTitleize()
    {
        $this->assertEquals(
            'Orders List',
            $this->stringer->titleize('orders list')
        );
    }

    /**
     * Test snakeize a text.
     *
     * @return void
     */
    public function testSnakeize()
    {
        $this->assertEquals(
            'orders_list',
            $this->stringer->snakeize('orders list')
        );
    }

    /**
     * Test kebabize a text.
     *
     * @return void
     */
    public function testKebabize()
    {
        $this->assertEquals(
            'orders-list',
            $this->stringer->kebabize('orders list')
        );
    }

    /**
     * Test camelize a text.
     *
     * @return void
     */
    public function testCamelize()
    {
        $this->assertEquals(
            'ordersList',
            $this->stringer->camelize('orders list')
        );
    }

    /**
     * Test pascalize a text.
     *
     * @return void
     */
    public function testPascalize()
    {
        $this->assertEquals(
            'OrdersList',
            $this->stringer->pascalize('orders list')
        );
    }

    /**
     * Test unpascalize a text.
     *
     * @return void
     */
    public function testUnpascalize()
    {
        $this->assertEquals(
            'orders_list',
            $this->stringer->unpascalize('OrdersList')
        );
    }

    /**
     * Test classilize a text.
     *
     * @return void
     */
    public function testClassilize()
    {
        $this->assertEquals(
            'OrdersList',
            $this->stringer->pascalize('orders list')
        );
    }

    /**
     * Test urlize a text.
     *
     * @return void
     */
    public function testUrlize()
    {
        $this->assertEquals(
            'orders-list',
            $this->stringer->urlize('orders list')
        );
    }

    /**
     * Test tableize a text.
     *
     * @return void
     */
    public function testTableize()
    {
        $this->assertEquals(
            'product_suppliers',
            $this->stringer->tableize('ProductSupplier')
        );
    }

    /**
     * Test singularize a text.
     *
     * @return void
     */
    public function testSingularize()
    {
        $this->assertEquals(
            'order',
            $this->stringer->singularize('orders')
        );
    }

    /**
     * Test pluralize a text.
     *
     * @return void
     */
    public function testPluralize()
    {
        foreach ([
            'order' => 'orders',
            'bus' => 'buses',
            'glass' => 'glasses',
            'brush' => 'brushes',
            'watch' => 'watches',
            'box' => 'boxes',
            'quiz' => 'quizzes',
        ] as $case => $valid) {
            $this->assertEquals($valid, $this->stringer->pluralize($case));
        }
    }
}
