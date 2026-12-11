<?php

declare(strict_types=1);

namespace Yiisoft\Html\Tests\Tag\Base;

use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Yiisoft\Html\Tests\Objects\TestTag;
use Yiisoft\Html\Tests\Support\ClassEnum;
use Yiisoft\Html\Tests\Support\IntegerEnum;

final class TagTest extends TestCase
{
    public static function dataAttributes(): array
    {
        return [
            ['<test>', []],
            ['<test>', ['id' => null]],
            ['<test id="main">', ['id' => 'main']],
            ['<test value="1&lt;&gt;">', ['value' => '1<>']],
            [
                '<test checked disabled required="yes">',
                ['checked' => true, 'disabled' => true, 'hidden' => false, 'required' => 'yes'],
            ],
            ['<test class>', ['class' => '']],
            ['<test class="red">', ['class' => 'red']],
            ['<test class="first second">', ['class' => ['first', 'second']]],
            ['<test>', ['class' => []]],
            ['<test style="width: 100px; height: 200px;">', ['style' => ['width' => '100px', 'height' => '200px']]],
            ['<test value="42" name="position">', ['value' => 42, 'name' => 'position']],
            [
                '<test id="x" class="a b" data-a="1" data-b="2" style="width: 100px;" any=\'[1,2]\'>',
                [
                    'id' => 'x',
                    'class' => ['a', 'b'],
                    'data' => ['a' => 1, 'b' => 2],
                    'style' => ['width' => '100px'],
                    'any' => [1, 2],
                ],
            ],
            [
                '<test data-a="0" data-b=\'[1,2]\' any="42">',
                [
                    'class' => [],
                    'style' => [],
                    'data' => ['a' => 0, 'b' => [1, 2]],
                    'any' => 42,
                ],
            ],
            [
                '<test data-foo=\'[]\'>',
                [
                    'data' => [
                        'foo' => [],
                    ],
                ],
            ],
        ];
    }

    #[DataProvider('dataAttributes')]
    public function testAttributes(string $expected, array $attributes): void
    {
        $this->assertSame($expected, (string) (new TestTag())->addAttributes($attributes));
        $this->assertSame($expected, (string) (new TestTag())->attributes($attributes));
    }

    public function testAttributesMerge(): void
    {
        $this->assertSame(
            '<test id="color" class="green">',
            (new TestTag())
                ->id('color')
                ->class('red')
                ->addAttributes(['class' => 'green'])
                ->render(),
        );
    }

    public function testReplaceAttributes(): void
    {
        $this->assertSame(
            '<test class="green">',
            (new TestTag())
                ->id('color')
                ->class('red')
                ->attributes(['class' => 'green'])
                ->render(),
        );
    }

    public function testUnionAttributes(): void
    {
        $this->assertSame(
            '<test class="red" id="color">',
            (new TestTag())
                ->class('red')
                ->unionAttributes(['class' => 'green', 'id' => 'color'])
                ->render(),
        );
    }

    public static function dataAttribute(): array
    {
        return [
            ['<test>', null],
            ['<test key="one">', 'one'],
            ['<test key="42">', 42],
        ];
    }

    #[DataProvider('dataAttribute')]
    public function testAttribute(string $expected, $value): void
    {
        $this->assertSame($expected, (new TestTag())
            ->attribute('key', $value)
            ->render());
    }

    public static function dataId(): array
    {
        return [
            ['<test>', null],
            ['<test id="main">', 'main'],
        ];
    }

    #[DataProvider('dataId')]
    public function testId(string $expected, ?string $id): void
    {
        $this->assertSame($expected, (string) (new TestTag())->id($id));
    }

    public function testIdEmptyString(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The tag id cannot be an empty string.');
        (new TestTag())->id('');
    }

    public static function dataAddClass(): array
    {
        return [
            ['<test class="main">', []],
            ['<test class="main">', ['main']],
            ['<test class="main bold">', ['bold']],
            ['<test class="main italic bold">', ['italic bold']],
            ['<test class="main italic bold">', ['italic', 'bold']],
            ['<test class="main test-class-1 test-class-2">', [ClassEnum::TEST_CLASS_1, ClassEnum::TEST_CLASS_2]],
            [
                '<test class="main test-class-1 test-class-2">',
                [IntegerEnum::A, ClassEnum::TEST_CLASS_1, IntegerEnum::B, ClassEnum::TEST_CLASS_2],
            ],
        ];
    }

    #[DataProvider('dataAddClass')]
    public function testAddClass(string $expected, array $class): void
    {
        $this->assertSame($expected, (string) (new TestTag())
            ->addClass('main')
            ->addClass(...$class));
    }

    public static function dataNewClass(): array
    {
        return [
            ['<test>', null],
            ['<test class>', ''],
            ['<test class="red">', 'red'],
        ];
    }

    #[DataProvider('dataNewClass')]
    public function testNewClass(string $expected, ?string $class): void
    {
        $this->assertSame($expected, (string) (new TestTag())->addClass($class));
    }

    public static function dataClass(): array
    {
        return [
            ['<test>', []],
            ['<test>', [null]],
            ['<test class>', ['']],
            ['<test class="main">', ['main']],
            ['<test class="main bold">', ['main bold']],
            ['<test class="main bold">', ['main', 'bold']],
            ['<test class="test-class-1 test-class-2">', [ClassEnum::TEST_CLASS_1, ClassEnum::TEST_CLASS_2]],
            [
                '<test class="test-class-1 test-class-2">',
                [IntegerEnum::A, ClassEnum::TEST_CLASS_1, IntegerEnum::B, ClassEnum::TEST_CLASS_2],
            ],
        ];
    }

    #[DataProvider('dataClass')]
    public function testClass(string $expected, array $class): void
    {
        $this->assertSame($expected, (string) (new TestTag())
            ->class('red')
            ->class(...$class));
    }

    public static function dataAddStyle(): iterable
    {
        yield ['<test style="width: 100px;">', 'width: 100px;'];
        yield ['<test style="width: 100px; height: 200px;">', ['width' => '100px', 'height' => '200px']];
        yield ['<test style="width: 100px;">', ['width' => '100px']];
        yield ['<test style="width: 100px; height: 200px;">', ['width' => '100px', 'color' => null, 'height' => '200px']];
        yield ['<test>', ['color' => null]];
    }

    #[DataProvider('dataAddStyle')]
    public function testAddStyle(string $expected, array|string $style): void
    {
        $result = (string) (new TestTag())->addStyle($style);
        $this->assertSame($expected, $result);
    }

    public function testAddStyleMerging(): void
    {
        $tag = (new TestTag())->addStyle('width: 100px;');

        $result = (string) $tag->addStyle(['width' => '200px', 'height' => '300px']);

        $this->assertSame(
            '<test style="width: 200px; height: 300px;">',
            $result,
        );
    }

    public function testAddStyleMergingWithoutOverwrite(): void
    {
        $tag = (new TestTag())->addStyle('width: 100px;');

        $result = (string) $tag->addStyle(['width' => '200px', 'height' => '300px'], false);

        $this->assertSame(
            '<test style="width: 100px; height: 300px;">',
            $result,
        );
    }

    #[TestWith(['width: 100px;'])]
    #[TestWith([['width' => '100px']])]
    public function testAddStyleMergingWithNullValue(array|string $style): void
    {
        $tag = (new TestTag())->addStyle($style);

        $result = (string) $tag->addStyle(['width' => null, 'height' => '200px']);

        $this->assertSame(
            '<test style="width: 100px; height: 200px;">',
            $result,
        );
    }

    public function testAddStyleWithExistingAttribute(): void
    {
        $tag = (new TestTag())->attribute('style', 'color: red;');

        $result = (string) $tag->addStyle('width: 100px;');

        $this->assertSame(
            '<test style="color: red; width: 100px;">',
            $result,
        );
    }

    public static function dataRemoveStyle(): iterable
    {
        yield [
            '<test>',
            new TestTag(),
            'width',
        ];
        yield [
            '<test>',
            (new TestTag())->addStyle('width: 100px;'),
            'width',
        ];
        yield [
            '<test style="height: 100px;">',
            (new TestTag())->addStyle('height: 100px; width: 100px;'),
            'width',
        ];
        yield [
            '<test style="color: red;">',
            (new TestTag())->addStyle('height: 100px; width: 100px; color: red;'),
            ['width', 'height'],
        ];
    }

    #[DataProvider('dataRemoveStyle')]
    public function testRemoveStyle(string $expected, TestTag $tag, string|array $properties): void
    {
        $result = (string) $tag->removeStyle($properties);

        $this->assertSame($expected, $result);
    }

    public function testImmutability(): void
    {
        $tag = new TestTag();
        $this->assertNotSame($tag, $tag->addAttributes([]));
        $this->assertNotSame($tag, $tag->attributes([]));
        $this->assertNotSame($tag, $tag->unionAttributes([]));
        $this->assertNotSame($tag, $tag->attribute('id', null));
        $this->assertNotSame($tag, $tag->id(null));
        $this->assertNotSame($tag, $tag->addClass('test'));
        $this->assertNotSame($tag, $tag->class('test'));
        $this->assertNotSame($tag, $tag->addStyle('width: 100px;'));
        $this->assertNotSame($tag, $tag->removeStyle('width'));
    }
}
