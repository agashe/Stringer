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
    public function testCapitalize(): void
    {
        $this->assertEquals('ABC', $this->stringer->capitalize('abc'));
    }

    /**
     * Test lowerize a text.
     *
     * @return void
     */
    public function testLowerize(): void
    {
        $this->assertEquals('abc', $this->stringer->lowerize('ABC'));
    }

    /**
     * Test titleize a text.
     *
     * @return void
     */
    public function testTitleize(): void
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
    public function testSnakeize(): void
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
    public function testKebabize(): void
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
    public function testCamelize(): void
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
    public function testPascalize(): void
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
    public function testUnpascalize(): void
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
    public function testClassilize(): void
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
    public function testUrlize(): void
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
    public function testTableize(): void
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
    public function testSingularize(): void
    {
        foreach ([
            'orders'     => 'order',
            'buses'      => 'bus',
            'glasses'    => 'glass',
            'brushes'    => 'brush',
            'watches'    => 'watch',
            'boxes'      => 'box',
            'quizzes'    => 'quiz',

            'cities'     => 'city',
            'boys'       => 'boy',
            'keys'       => 'key',
            'days'       => 'day',
            'babies'     => 'baby',
            'ladies'     => 'lady',

            'knives'     => 'knife',
            'wives'      => 'wife',
            'leaves'     => 'leaf',
            'wolves'     => 'wolf',
            'lives'      => 'life',

            'mice'       => 'mouse',
            'lice'       => 'louse',
            'children'   => 'child',
            'people'     => 'person',
            'men'        => 'man',
            'women'      => 'woman',
            'oxen'       => 'ox',

            'analyses'   => 'analysis',
            'bases'      => 'basis',
            'crises'     => 'crisis',
            'theses'     => 'thesis',

            'data'       => 'data',
            'media'      => 'medium',
            'bacteria'   => 'bacterium',

            'indices'    => 'index',
            'matrices'   => 'matrix',
            'vertices'   => 'vertex',
            'appendices' => 'appendix',

            'tomatoes'   => 'tomato',
            'potatoes'   => 'potato',
            'heroes'     => 'hero',

            'photos'     => 'photo',
            'pianos'     => 'piano',
            'roofs'      => 'roof',

            'deer'       => 'deer',
            'sheep'      => 'sheep',
            'fish'       => 'fish',
            'series'     => 'series',
            'species'    => 'species',

            'geese'       => 'goose',
            'teeth'       => 'tooth',
            'feet'        => 'foot',
            'cacti'       => 'cactus',
            'fungi'       => 'fungus',
            'phenomena'   => 'phenomenon',
            'criteria'    => 'criterion',
            'diagnoses'   => 'diagnosis',
            'thieves'     => 'thief',
            'shelves'     => 'shelf',
            'halves'      => 'half',
            'oxen'        => 'ox',
        ] as $case => $valid) {
            $this->assertEquals($valid, $this->stringer->singularize($case));
        }
    }

    /**
     * Test pluralize a text.
     *
     * @return void
     */
    public function testPluralize(): void
    {
        foreach ([
            'order'     => 'orders',
            'bus'       => 'buses',
            'glass'     => 'glasses',
            'brush'     => 'brushes',
            'watch'     => 'watches',
            'box'       => 'boxes',
            'quiz'      => 'quizzes',

            'city'      => 'cities',
            'boy'       => 'boys',
            'key'       => 'keys',
            'day'       => 'days',
            'baby'      => 'babies',
            'lady'      => 'ladies',

            'knife'     => 'knives',
            'wife'      => 'wives',
            'leaf'      => 'leaves',
            'wolf'      => 'wolves',
            'life'      => 'lives',

            'mouse'     => 'mice',
            'louse'     => 'lice',
            'child'     => 'children',
            'person'    => 'people',
            'man'       => 'men',
            'woman'     => 'women',
            'ox'        => 'oxen',

            'analysis'  => 'analyses',
            'basis'     => 'bases',
            'crisis'    => 'crises',
            'thesis'    => 'theses',

            'datum'     => 'data',
            'medium'    => 'media',
            'bacterium' => 'bacteria',

            'index'     => 'indices',
            'matrix'    => 'matrices',
            'vertex'    => 'vertices',
            'appendix'  => 'appendices',

            'tomato'    => 'tomatoes',
            'potato'    => 'potatoes',
            'hero'      => 'heroes',

            'photo'     => 'photos',
            'piano'     => 'pianos',
            'roof'      => 'roofs',

            'sheep'     => 'sheep',
            'fish'      => 'fish',
            'series'    => 'series',
            'species'   => 'species',

            'goose'       => 'geese',
            'tooth'       => 'teeth',
            'foot'        => 'feet',
            'cactus'      => 'cacti',
            'fungus'      => 'fungi',
            'phenomenon'  => 'phenomena',
            'criterion'   => 'criteria',
            'diagnosis'   => 'diagnoses',
            'thief'       => 'thieves',
            'shelf'       => 'shelves',
            'half'        => 'halves',
            'ox'          => 'oxen',
        ] as $case => $valid) {
            $this->assertEquals($valid, $this->stringer->pluralize($case));
        }
    }
}
