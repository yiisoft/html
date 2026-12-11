<?php

declare(strict_types=1);

namespace Yiisoft\Html\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Yiisoft\Html\Html;
use Yiisoft\Html\Tag\Div;
use Yiisoft\Html\Tests\Objects\StringableObject;
use Yiisoft\Html\Tests\Support\ClassEnum;
use Yiisoft\Html\Tests\Support\IntegerEnum;

use function array_key_exists;

final class HtmlTest extends TestCase
{
    public static function dataEscapeJavaScriptStringValue(): array
    {
        return [
            ['</script>', '<\/script>'],
            ['"double" quotes', '\"double\" quotes'],
            ["'single' quotes", "\'single\' quotes"],
            ['slashes //\\', 'slashes \/\/\\\\'],
            [36.6, '36.6'],
        ];
    }

    #[DataProvider('dataEscapeJavaScriptStringValue')]
    public function testEscapeJavaScriptStringValue(mixed $value, string $expected): void
    {
        $this->assertSame($expected, Html::escapeJavaScriptStringValue($value));
    }

    public function testTag(): void
    {
        $this->assertSame('<h1></h1>', Html::tag('h1')->render());
        $this->assertSame('<h1>hello</h1>', Html::tag('h1', 'hello')->render());
        $this->assertSame('<h1 id="main">hello</h1>', Html::tag('h1', 'hello', ['id' => 'main'])->render());
        $this->assertSame('<div><p>Hello</p></div>', Html::tag('div', Html::p('Hello'))->render());
        $this->assertSame('<h1>42</h1>', Html::tag('h1', 42)->render());
        $this->assertSame('<h1>3.14</h1>', Html::tag('h1', 3.14)->render());
        $this->assertSame('<h1></h1>', Html::tag('h1', null)->render());
    }

    public function testNormalTag(): void
    {
        $this->assertSame('<h1></h1>', Html::normalTag('h1')->render());
        $this->assertSame('<col></col>', Html::normalTag('col')->render());
        $this->assertSame('<h1>hello</h1>', Html::normalTag('h1', 'hello')->render());
        $this->assertSame('<h1 id="main">hello</h1>', Html::normalTag('h1', 'hello', ['id' => 'main'])->render());
        $this->assertSame('<div><p>Hello</p></div>', Html::normalTag('div', Html::p('Hello'))->render());
        $this->assertSame('<h1>42</h1>', Html::normalTag('h1', 42)->render());
        $this->assertSame('<h1>3.14</h1>', Html::normalTag('h1', 3.14)->render());
        $this->assertSame('<h1></h1>', Html::normalTag('h1', null)->render());
    }

    public function testVoidTag(): void
    {
        $this->assertSame('<h1>', Html::voidTag('h1')->render());
        $this->assertSame('<h1 id="main">', Html::voidTag('h1', ['id' => 'main'])->render());
    }

    public function testOpenTag(): void
    {
        $this->assertSame('<div>', Html::openTag('div'));
        $this->assertSame(
            '<span id="test" class="title">',
            Html::openTag('span', ['id' => 'test', 'class' => 'title']),
        );
    }

    public function testCloseTag(): void
    {
        $this->assertSame('</div>', Html::closeTag('div'));
    }

    public function testStyle(): void
    {
        $this->assertSame('<style></style>', Html::style()->render());
        $this->assertSame('<style>.red{color:#f00}</style>', Html::style('.red{color:#f00}')->render());
        $this->assertSame(
            '<style id="main">.red{color:#f00}</style>',
            Html::style('.red{color:#f00}', ['id' => 'main'])->render(),
        );
        $this->assertSame(
            '<style>body{}</style>',
            Html::style(new StringableObject('body{}'))->render(),
        );
    }

    public function testScript(): void
    {
        $this->assertSame('<script></script>', Html::script()->render());
        $this->assertSame('<script>alert(15)</script>', Html::script('alert(15)')->render());
        $this->assertSame(
            '<script id="main">alert(15)</script>',
            Html::script('alert(15)', ['id' => 'main'])->render(),
        );
        $this->assertSame(
            '<script>alert(1)</script>',
            Html::script(new StringableObject('alert(1)'))->render(),
        );
    }

    public function testNoscript(): void
    {
        $this->assertSame('<noscript></noscript>', Html::noscript()->render());
        $this->assertSame('<noscript>hello</noscript>', Html::noscript('hello')->render());
        $this->assertSame('<noscript><div></div></noscript>', Html::noscript(new Div())->render());
        $this->assertSame('<noscript>42</noscript>', Html::noscript(42)->render());
        $this->assertSame('<noscript>3.14</noscript>', Html::noscript(3.14)->render());
        $this->assertSame('<noscript></noscript>', Html::noscript(null)->render());
    }

    public function testTitle(): void
    {
        $this->assertSame('<title></title>', Html::title()->render());
        $this->assertSame('<title>hello</title>', Html::title('hello')->render());
        $this->assertSame('<title id="main">hello</title>', Html::title('hello', ['id' => 'main'])->render());
        $this->assertSame('<title>hello</title>', Html::title(new StringableObject('hello'))->render());
        $this->assertSame('<title>42</title>', Html::title(42)->render());
        $this->assertSame('<title>3.14</title>', Html::title(3.14)->render());
        $this->assertSame('<title></title>', Html::title(null)->render());
    }

    public function testMeta(): void
    {
        $this->assertSame('<meta>', Html::meta()->render());
        $this->assertSame(
            '<meta name="keywords" content="yii" id="main">',
            Html::meta(['name' => 'keywords', 'content' => 'yii', 'id' => 'main'])->render(),
        );
    }

    public function testLink(): void
    {
        $this->assertSame('<link>', Html::link()->render());
        $this->assertSame('<link href>', Html::link('')->render());
        $this->assertSame('<link href="main.css">', Html::link('main.css')->render());
        $this->assertSame(
            '<link id="main" href="main.css">',
            Html::link('main.css', ['id' => 'main'])->render(),
        );
    }

    public function testCssFile(): void
    {
        $this->assertSame(
            '<link rel="stylesheet" href="http://example.com">',
            Html::cssFile('http://example.com')->render(),
        );
        $this->assertSame(
            '<link rel="stylesheet" href>',
            Html::cssFile('')->render(),
        );
        $this->assertSame(
            '<link rel="stylesheet" href="http://example.com" id="main">',
            Html::cssFile('http://example.com', ['id' => 'main'])->render(),
        );
    }

    public function testJavaScriptFile(): void
    {
        $this->assertSame(
            '<script src="http://example.com"></script>',
            Html::javaScriptFile('http://example.com')->render(),
        );
        $this->assertSame(
            '<script src></script>',
            Html::javaScriptFile('')->render(),
        );
        $this->assertSame(
            '<script src="http://example.com" id="main"></script>',
            Html::javaScriptFile('http://example.com', ['id' => 'main'])->render(),
        );
    }

    public function testA(): void
    {
        $this->assertSame('<a></a>', Html::a()->render());
        $this->assertSame('<a>link</a>', Html::a('link')->render());
        $this->assertSame('<a href="https://example.com">link</a>', Html::a('link', 'https://example.com')->render());
        $this->assertSame(
            '<a id="home" href="https://example.com">link</a>',
            Html::a('link', 'https://example.com', ['id' => 'home'])->render(),
        );
        $this->assertSame('<a><span>Hello</span></a>', Html::a(Html::span('Hello'))->render());
        $this->assertSame('<a>42</a>', Html::a(42)->render());
        $this->assertSame('<a>3.14</a>', Html::a(3.14)->render());
        $this->assertSame('<a></a>', Html::a(null)->render());
    }

    public function testMailto(): void
    {
        $this->assertSame(
            '<a href="mailto:info@example.com">info@example.com</a>',
            Html::mailto('info@example.com')->render(),
        );
        $this->assertSame(
            '<a href="mailto:info@example.com">contact me</a>',
            Html::mailto('contact me', 'info@example.com')->render(),
        );
        $this->assertSame(
            '<a href="mailto:info@example.com" id="contact">contact me</a>',
            Html::mailto('contact me', 'info@example.com', ['id' => 'contact'])->render(),
        );
        $this->assertSame(
            '<a href="mailto:42">42</a>',
            Html::mailto(42)->render(),
        );
        $this->assertSame(
            '<a href="mailto:info@example.com">42</a>',
            Html::mailto(42, 'info@example.com')->render(),
        );
        $this->assertSame(
            '<a></a>',
            Html::mailto(null)->render(),
        );
    }

    public function testImg(): void
    {
        $this->assertSame('<img alt>', Html::img()->render());
        $this->assertSame('<img src alt>', Html::img('')->render());
        $this->assertSame('<img>', Html::img(null, null)->render());
        $this->assertSame('<img src="face.png" alt="My Face">', Html::img('face.png', 'My Face')->render());
        $this->assertSame('<img id="picture" src="face.png" alt="My Face">', Html::img('face.png', 'My Face', ['id' => 'picture'])->render());
    }

    public function testFieldset(): void
    {
        $this->assertSame(
            '<fieldset></fieldset>',
            Html::fieldset()->render(),
        );
        $this->assertSame(
            '<fieldset id="MyFields"></fieldset>',
            Html::fieldset(['id' => 'MyFields'])->render(),
        );
    }

    public function testForm(): void
    {
        $this->assertSame(
            '<form></form>',
            Html::form()->render(),
        );
        $this->assertSame(
            '<form action="https://example.com/send"></form>',
            Html::form('https://example.com/send')->render(),
        );
        $this->assertSame(
            '<form action="https://example.com/send" method="GET"></form>',
            Html::form('https://example.com/send', 'GET')->render(),
        );
        $this->assertSame(
            '<form class="red-form" action="https://example.com/send" method="GET"></form>',
            Html::form('https://example.com/send', 'GET', ['class' => 'red-form'])->render(),
        );
    }

    public function testLabel(): void
    {
        $this->assertSame('<label></label>', Html::label()->render());
        $this->assertSame('<label>Name</label>', Html::label('Name')->render());
        $this->assertSame('<label for>Name</label>', Html::label('Name', '')->render());
        $this->assertSame('<label for="fieldName">Name</label>', Html::label('Name', 'fieldName')->render());
        $this->assertSame('<label><span>Hello</span></label>', Html::label(Html::span('Hello'))->render());
        $this->assertSame('<label>42</label>', Html::label(42)->render());
        $this->assertSame('<label></label>', Html::label(null)->render());
    }

    public function testLegend(): void
    {
        $this->assertSame(
            '<legend></legend>',
            Html::legend()->render(),
        );
        $this->assertSame(
            '<legend>Your data</legend>',
            Html::legend('Your data')->render(),
        );
        $this->assertSame(
            '<legend id="MyLegend">Your data</legend>',
            Html::legend('Your data', ['id' => 'MyLegend'])->render(),
        );
        $this->assertSame('<legend>42</legend>', Html::legend(42)->render());
        $this->assertSame('<legend></legend>', Html::legend(null)->render());
    }

    public function testButton(): void
    {
        $this->assertSame(
            '<button type="button">Button</button>',
            Html::button('Button')->render(),
        );
        $this->assertSame(
            '<button type="button" id="main">Button</button>',
            Html::button('Button', ['id' => 'main'])->render(),
        );
        $this->assertSame(
            '<button type="button">42</button>',
            Html::button(42)->render(),
        );
        $this->assertSame(
            '<button type="button"></button>',
            Html::button(null)->render(),
        );
    }

    public function testSubmitButton(): void
    {
        $this->assertSame(
            '<button type="submit">Submit</button>',
            Html::submitButton('Submit')->render(),
        );
        $this->assertSame(
            '<button type="submit" id="main">Submit</button>',
            Html::submitButton('Submit', ['id' => 'main'])->render(),
        );
        $this->assertSame(
            '<button type="submit">42</button>',
            Html::submitButton(42)->render(),
        );
    }

    public function testResetButton(): void
    {
        $this->assertSame(
            '<button type="reset">Reset</button>',
            Html::resetButton('Reset')->render(),
        );
        $this->assertSame(
            '<button type="reset" id="main">Reset</button>',
            Html::resetButton('Reset', ['id' => 'main'])->render(),
        );
        $this->assertSame(
            '<button type="reset">42</button>',
            Html::resetButton(42)->render(),
        );
    }

    public function testInput(): void
    {
        $this->assertSame('<input type>', Html::input('')->render());
        $this->assertSame('<input type="text">', Html::input('text')->render());
        $this->assertSame('<input type="text" name>', Html::input('text', '')->render());
        $this->assertSame('<input type="text" value>', Html::input('text', null, '')->render());
        $this->assertSame('<input type="text" name="test">', Html::input('text', 'test')->render());
        $this->assertSame(
            '<input type="text" name="test" value="43">',
            Html::input('text', 'test', '43')->render(),
        );
        $this->assertSame(
            '<input type="text" name="test" value="43" data-key="x101">',
            Html::input('text', 'test', '43', ['data-key' => 'x101'])->render(),
        );
    }

    public function testButtonInput(): void
    {
        $this->assertSame('<input type="button" value="Button">', Html::buttonInput()->render());
        $this->assertSame('<input type="button">', Html::buttonInput(null)->render());
        $this->assertSame('<input type="button" value>', Html::buttonInput('')->render());
        $this->assertSame('<input type="button" value="Go">', Html::buttonInput('Go')->render());
        $this->assertSame(
            '<input type="button" value="Go" data-key="x101">',
            Html::buttonInput('Go', ['data-key' => 'x101'])->render(),
        );
    }

    public function testSubmitInput(): void
    {
        $this->assertSame('<input type="submit" value="Submit">', Html::submitInput()->render());
        $this->assertSame('<input type="submit">', Html::submitInput(null)->render());
        $this->assertSame('<input type="submit" value>', Html::submitInput('')->render());
        $this->assertSame('<input type="submit" value="Go">', Html::submitInput('Go')->render());
        $this->assertSame(
            '<input type="submit" value="Go" data-key="x101">',
            Html::submitInput('Go', ['data-key' => 'x101'])->render(),
        );
    }

    public function testResetInput(): void
    {
        $this->assertSame('<input type="reset" value="Reset">', Html::resetInput()->render());
        $this->assertSame('<input type="reset">', Html::resetInput(null)->render());
        $this->assertSame('<input type="reset" value>', Html::resetInput('')->render());
        $this->assertSame('<input type="reset" value="Go">', Html::resetInput('Go')->render());
        $this->assertSame(
            '<input type="reset" value="Go" data-key="x101">',
            Html::resetInput('Go', ['data-key' => 'x101'])->render(),
        );
    }

    public function testTextInput(): void
    {
        $this->assertSame('<input type="text">', Html::textInput()->render());
        $this->assertSame('<input type="text" name>', Html::textInput('')->render());
        $this->assertSame('<input type="text" value>', Html::textInput(null, '')->render());
        $this->assertSame('<input type="text" name="test">', Html::textInput('test')->render());
        $this->assertSame(
            '<input type="text" name="test" value="43">',
            Html::textInput('test', '43')->render(),
        );
        $this->assertSame(
            '<input type="text" name="test" value="43" required>',
            Html::textInput('test', '43', ['required' => true])->render(),
        );
    }

    public function testColorInput(): void
    {
        $this->assertSame('<input type="color">', Html::color()->render());
        $this->assertSame('<input name type="color">', Html::color('')->render());
        $this->assertSame('<input value type="color">', Html::color(null, '')->render());
        $this->assertSame('<input name="test" type="color">', Html::color('test')->render());
        $this->assertSame(
            '<input name="test" value="#ff0000" type="color">',
            Html::color('test', '#ff0000')->render(),
        );
        $this->assertSame(
            '<input name="test" value="#ff0000" required type="color">',
            Html::color('test', '#ff0000', ['required' => true])->render(),
        );
    }

    public function testHiddenInput(): void
    {
        $this->assertSame('<input type="hidden">', Html::hiddenInput()->render());
        $this->assertSame('<input type="hidden" name>', Html::hiddenInput('')->render());
        $this->assertSame('<input type="hidden" value>', Html::hiddenInput(null, '')->render());
        $this->assertSame('<input type="hidden" name="test">', Html::hiddenInput('test')->render());
        $this->assertSame(
            '<input type="hidden" name="test" value="43">',
            Html::hiddenInput('test', '43')->render(),
        );
        $this->assertSame(
            '<input type="hidden" name="test" value="43" id="ABC">',
            Html::hiddenInput('test', '43', ['id' => 'ABC'])->render(),
        );
    }

    public function testPasswordInput(): void
    {
        $this->assertSame('<input type="password">', Html::passwordInput()->render());
        $this->assertSame('<input type="password" name>', Html::passwordInput('')->render());
        $this->assertSame('<input type="password" value>', Html::passwordInput(null, '')->render());
        $this->assertSame('<input type="password" name="test">', Html::passwordInput('test')->render());
        $this->assertSame(
            '<input type="password" name="test" value="43">',
            Html::passwordInput('test', '43')->render(),
        );
        $this->assertSame(
            '<input type="password" name="test" value="43" data-key="7">',
            Html::passwordInput('test', '43', ['data-key' => '7'])->render(),
        );
    }

    public function testFile(): void
    {
        $this->assertSame('<input type="file">', Html::file()->render());
        $this->assertSame('<input name type="file">', Html::file('')->render());
        $this->assertSame('<input value type="file">', Html::file(null, '')->render());
        $this->assertSame('<input name="test" type="file">', Html::file('test')->render());
        $this->assertSame(
            '<input name="test" value="43" type="file">',
            Html::file('test', '43')->render(),
        );
        $this->assertSame(
            '<input name="test" value="43" class="photo" type="file">',
            Html::file('test', '43', ['class' => 'photo'])->render(),
        );
    }

    public function testRadio(): void
    {
        $this->assertSame('<input type="radio">', Html::radio()->render());
        $this->assertSame('<input name type="radio">', Html::radio('')->render());
        $this->assertSame('<input value type="radio">', Html::radio(null, '')->render());
        $this->assertSame('<input name="test" type="radio">', Html::radio('test')->render());
        $this->assertSame(
            '<input name="test" value="43" type="radio">',
            Html::radio('test', '43')->render(),
        );
        $this->assertSame(
            '<input name="test" value="43" readonly type="radio">',
            Html::radio('test', '43', ['readonly' => true])->render(),
        );
    }

    public function testCheckbox(): void
    {
        $this->assertSame('<input type="checkbox">', Html::checkbox()->render());
        $this->assertSame('<input name type="checkbox">', Html::checkbox('')->render());
        $this->assertSame('<input value type="checkbox">', Html::checkbox(null, '')->render());
        $this->assertSame('<input name="test" type="checkbox">', Html::checkbox('test')->render());
        $this->assertSame(
            '<input name="test" value="43" type="checkbox">',
            Html::checkbox('test', '43')->render(),
        );
        $this->assertSame(
            '<input name="test" value="43" readonly type="checkbox">',
            Html::checkbox('test', '43', ['readonly' => true])->render(),
        );
    }

    public function testRange(): void
    {
        $this->assertSame('<input type="range">', Html::range()->render());
        $this->assertSame('<input name type="range">', Html::range('')->render());
        $this->assertSame('<input value type="range">', Html::range(null, '')->render());
        $this->assertSame('<input name="test" type="range">', Html::range('test')->render());
        $this->assertSame(
            '<input name="test" value="43" type="range">',
            Html::range('test', '43')->render(),
        );
        $this->assertSame(
            '<input name="test" value="43" readonly type="range">',
            Html::range('test', '43', ['readonly' => true])->render(),
        );
    }

    public function testSelect(): void
    {
        $this->assertSame('<select></select>', Html::select()->render());
        $this->assertSame('<select name></select>', Html::select('')->render());
        $this->assertSame('<select name="test"></select>', Html::select('test')->render());
    }

    public function testOptgroup(): void
    {
        $this->assertSame('<optgroup></optgroup>', Html::optgroup()->render());
    }

    public function testOption(): void
    {
        $this->assertSame('<option></option>', Html::option()->render());
        $this->assertSame('<option value></option>', Html::option('', '')->render());
        $this->assertSame('<option>test</option>', Html::option('test')->render());
        $this->assertSame('<option value="42">test</option>', Html::option('test', 42)->render());
        $this->assertSame('<option><span>Hello</span></option>', Html::option(Html::span('Hello'))->render());
        $this->assertSame('<option>42</option>', Html::option(42)->render());
        $this->assertSame('<option>3.14</option>', Html::option(3.14)->render());
        $this->assertSame('<option></option>', Html::option(null)->render());
    }

    public function testTextarea(): void
    {
        $this->assertSame('<textarea></textarea>', Html::textarea()->render());
        $this->assertSame('<textarea name></textarea>', Html::textarea('')->render());
        $this->assertSame('<textarea name="test"></textarea>', Html::textarea('test')->render());
        $this->assertSame('<textarea name="test">body</textarea>', Html::textarea('test', 'body')->render());
        $this->assertSame(
            '<textarea name="test" readonly>body</textarea>',
            Html::textarea('test', 'body', ['readonly' => true])->render(),
        );
    }

    public function testCheckboxList(): void
    {
        $this->assertSame(
            '<input type="hidden" name="test" value="0">' . "\n"
                . '<div id="main">' . "\n"
                . '<label><input name="test[]" value="1" type="checkbox"> One</label>' . "\n"
                . '<label><input name="test[]" value="2" checked type="checkbox"> Two</label>' . "\n"
                . '<label><input name="test[]" value="5" checked type="checkbox"> Five</label>' . "\n"
                . '</div>',
            Html::checkboxList('test')
                ->items([1 => 'One', 2 => 'Two', 5 => 'Five'])
                ->uncheckValue(0)
                ->value(2, 5)
                ->containerAttributes(['id' => 'main'])
                ->render(),
        );
    }

    public function testRadioList(): void
    {
        $this->assertSame(
            '<input type="hidden" name="test" value="0">' . "\n"
                . '<div id="main">' . "\n"
                . '<label><input name="test" value="1" type="radio"> One</label>' . "\n"
                . '<label><input name="test" value="2" checked type="radio"> Two</label>' . "\n"
                . '<label><input name="test" value="5" type="radio"> Five</label>' . "\n"
                . '</div>',
            Html::radioList('test')
                ->items([1 => 'One', 2 => 'Two', 5 => 'Five'])
                ->uncheckValue(0)
                ->value(2)
                ->containerAttributes(['id' => 'main'])
                ->render(),
        );
    }

    public function testDiv(): void
    {
        $this->assertSame('<div></div>', Html::div()->render());
        $this->assertSame('<div>hello</div>', Html::div('hello')->render());
        $this->assertSame('<div id="main">hello</div>', Html::div('hello', ['id' => 'main'])->render());
        $this->assertSame('<div><span>Hello</span></div>', Html::div(Html::span('Hello'))->render());
        $this->assertSame('<div>42</div>', Html::div(42)->render());
        $this->assertSame('<div>3.14</div>', Html::div(3.14)->render());
        $this->assertSame('<div></div>', Html::div(null)->render());
    }

    public function testSpan(): void
    {
        $this->assertSame('<span></span>', Html::span()->render());
        $this->assertSame('<span>hello</span>', Html::span('hello')->render());
        $this->assertSame('<span id="main">hello</span>', Html::span('hello', ['id' => 'main'])->render());
        $this->assertSame('<span><span>Hello</span></span>', Html::span(Html::span('Hello'))->render());
        $this->assertSame('<span>42</span>', Html::span(42)->render());
        $this->assertSame('<span></span>', Html::span(null)->render());
    }

    public function testEm(): void
    {
        $this->assertSame('<em></em>', Html::em()->render());
        $this->assertSame('<em>hello</em>', Html::em('hello')->render());
        $this->assertSame('<em id="main">hello</em>', Html::em('hello', ['id' => 'main'])->render());
        $this->assertSame('<em><span>Hello</span></em>', Html::em(Html::span('Hello'))->render());
    }

    public function testStrong(): void
    {
        $this->assertSame('<strong></strong>', Html::strong()->render());
        $this->assertSame('<strong>hello</strong>', Html::strong('hello')->render());
        $this->assertSame('<strong id="main">hello</strong>', Html::strong('hello', ['id' => 'main'])->render());
        $this->assertSame('<strong><span>Hello</span></strong>', Html::strong(Html::span('Hello'))->render());
    }

    public function testSmall(): void
    {
        $this->assertSame('<small></small>', Html::small()->render());
        $this->assertSame('<small>hello</small>', Html::small('hello')->render());
        $this->assertSame('<small id="main">hello</small>', Html::small('hello', ['id' => 'main'])->render());
        $this->assertSame('<small><span>Hello</span></small>', Html::small(Html::span('Hello'))->render());
    }

    public function testB(): void
    {
        $this->assertSame('<b></b>', Html::b()->render());
        $this->assertSame('<b>hello</b>', Html::b('hello')->render());
        $this->assertSame('<b id="main">hello</b>', Html::b('hello', ['id' => 'main'])->render());
        $this->assertSame('<b><span>Hello</span></b>', Html::b(Html::span('Hello'))->render());
    }

    public function testI(): void
    {
        $this->assertSame('<i></i>', Html::i()->render());
        $this->assertSame('<i>hello</i>', Html::i('hello')->render());
        $this->assertSame('<i id="main">hello</i>', Html::i('hello', ['id' => 'main'])->render());
        $this->assertSame('<i><span>Hello</span></i>', Html::i(Html::span('Hello'))->render());
    }

    public function testH1(): void
    {
        $this->assertSame('<h1></h1>', Html::h1()->render());
        $this->assertSame('<h1>hello</h1>', Html::h1('hello')->render());
        $this->assertSame('<h1 id="main">hello</h1>', Html::h1('hello', ['id' => 'main'])->render());
        $this->assertSame('<h1><span>Hello</span></h1>', Html::h1(Html::span('Hello'))->render());
        $this->assertSame('<h1>42</h1>', Html::h1(42)->render());
        $this->assertSame('<h1></h1>', Html::h1(null)->render());
    }

    public function testH2(): void
    {
        $this->assertSame('<h2></h2>', Html::h2()->render());
        $this->assertSame('<h2>hello</h2>', Html::h2('hello')->render());
        $this->assertSame('<h2 id="main">hello</h2>', Html::h2('hello', ['id' => 'main'])->render());
        $this->assertSame('<h2><span>Hello</span></h2>', Html::h2(Html::span('Hello'))->render());
    }

    public function testH3(): void
    {
        $this->assertSame('<h3></h3>', Html::h3()->render());
        $this->assertSame('<h3>hello</h3>', Html::h3('hello')->render());
        $this->assertSame('<h3 id="main">hello</h3>', Html::h3('hello', ['id' => 'main'])->render());
        $this->assertSame('<h3><span>Hello</span></h3>', Html::h3(Html::span('Hello'))->render());
    }

    public function testH4(): void
    {
        $this->assertSame('<h4></h4>', Html::h4()->render());
        $this->assertSame('<h4>hello</h4>', Html::h4('hello')->render());
        $this->assertSame('<h4 id="main">hello</h4>', Html::h4('hello', ['id' => 'main'])->render());
        $this->assertSame('<h4><span>Hello</span></h4>', Html::h4(Html::span('Hello'))->render());
    }

    public function testH5(): void
    {
        $this->assertSame('<h5></h5>', Html::h5()->render());
        $this->assertSame('<h5>hello</h5>', Html::h5('hello')->render());
        $this->assertSame('<h5 id="main">hello</h5>', Html::h5('hello', ['id' => 'main'])->render());
        $this->assertSame('<h5><span>Hello</span></h5>', Html::h5(Html::span('Hello'))->render());
    }

    public function testH6(): void
    {
        $this->assertSame('<h6></h6>', Html::h6()->render());
        $this->assertSame('<h6>hello</h6>', Html::h6('hello')->render());
        $this->assertSame('<h6 id="main">hello</h6>', Html::h6('hello', ['id' => 'main'])->render());
        $this->assertSame('<h6><span>Hello</span></h6>', Html::h6(Html::span('Hello'))->render());
    }

    public function testP(): void
    {
        $this->assertSame('<p></p>', Html::p()->render());
        $this->assertSame('<p>hello</p>', Html::p('hello')->render());
        $this->assertSame('<p id="main">hello</p>', Html::p('hello', ['id' => 'main'])->render());
        $this->assertSame('<p><span>Hello</span></p>', Html::p(Html::span('Hello'))->render());
        $this->assertSame('<p>42</p>', Html::p(42)->render());
        $this->assertSame('<p></p>', Html::p(null)->render());
    }

    public function testUl(): void
    {
        $this->assertSame('<ul></ul>', Html::ul()->render());
        $this->assertSame('<ul id="main"></ul>', Html::ul(['id' => 'main'])->render());
        $this->assertSame(
            "<ul id=\"main\">\n<li>item 1</li>\n</ul>",
            Html::ul(['id' => 'main'])
                ->items(Html::li('item 1'))
                ->render(),
        );
    }

    public function testOl(): void
    {
        $this->assertSame('<ol></ol>', Html::ol()->render());
        $this->assertSame('<ol id="main"></ol>', Html::ol(['id' => 'main'])->render());
        $this->assertSame(
            "<ol id=\"main\">\n<li>item 1</li>\n</ol>",
            Html::ol(['id' => 'main'])
                ->items(Html::li('item 1'))
                ->render(),
        );
    }

    public function testLi(): void
    {
        $this->assertSame('<li></li>', Html::li()->render());
        $this->assertSame('<li>hello</li>', Html::li('hello')->render());
        $this->assertSame('<li><span>Hello</span></li>', Html::li(Html::span('Hello'))->render());

        $this->assertSame(
            '<li class="item" id="item-1">Content</li>',
            Html::li('Content', ['class' => 'item', 'id' => 'item-1'])->render(),
        );
        $this->assertSame('<li class="empty"></li>', Html::li(attributes: ['class' => 'empty'])->render());
        $this->assertSame('<li>42</li>', Html::li(42)->render());
        $this->assertSame('<li>3.14</li>', Html::li(3.14)->render());
        $this->assertSame('<li></li>', Html::li(null)->render());
    }

    public function testDatalist(): void
    {
        $this->assertSame('<datalist></datalist>', Html::datalist()->render());
        $this->assertSame('<datalist id="numbers"></datalist>', Html::datalist(['id' => 'numbers'])->render());
    }

    public function testCaption(): void
    {
        $this->assertSame('<caption></caption>', Html::caption()->render());
        $this->assertSame('<caption>Hello</caption>', Html::caption('Hello')->render());
        $this->assertSame(
            '<caption class="red">Hello</caption>',
            Html::caption('Hello', ['class' => 'red'])->render(),
        );
        $this->assertSame('<caption><span>Hello</span></caption>', Html::caption(Html::span('Hello'))->render());
        $this->assertSame('<caption>42</caption>', Html::caption(42)->render());
        $this->assertSame('<caption></caption>', Html::caption(null)->render());
    }

    public function testCol(): void
    {
        $this->assertSame('<col>', Html::col()->render());
        $this->assertSame('<col class="red">', Html::col(['class' => 'red'])->render());
    }

    public function testColgroup(): void
    {
        $this->assertSame('<colgroup></colgroup>', Html::colgroup()->render());
        $this->assertSame('<colgroup class="red"></colgroup>', Html::colgroup(['class' => 'red'])->render());
    }

    public function testTable(): void
    {
        $this->assertSame('<table></table>', Html::table()->render());
        $this->assertSame('<table class="red"></table>', Html::table(['class' => 'red'])->render());
    }

    public function testThead(): void
    {
        $this->assertSame('<thead></thead>', Html::thead()->render());
        $this->assertSame('<thead class="red"></thead>', Html::thead(['class' => 'red'])->render());
    }

    public function testTbody(): void
    {
        $this->assertSame('<tbody></tbody>', Html::tbody()->render());
        $this->assertSame('<tbody class="red"></tbody>', Html::tbody(['class' => 'red'])->render());
    }

    public function testTfoot(): void
    {
        $this->assertSame('<tfoot></tfoot>', Html::tfoot()->render());
        $this->assertSame('<tfoot class="red"></tfoot>', Html::tfoot(['class' => 'red'])->render());
    }

    public function testTr(): void
    {
        $this->assertSame('<tr></tr>', Html::tr()->render());
        $this->assertSame('<tr class="red"></tr>', Html::tr(['class' => 'red'])->render());
    }

    public function testTd(): void
    {
        $this->assertSame('<td></td>', Html::td()->render());
        $this->assertSame('<td>Hello</td>', Html::td('Hello')->render());
        $this->assertSame('<td class="red">Hello</td>', Html::td('Hello', ['class' => 'red'])->render());
        $this->assertSame('<td><span>Hello</span></td>', Html::td(Html::span('Hello'))->render());
        $this->assertSame('<td>42</td>', Html::td(42)->render());
        $this->assertSame('<td>3.14</td>', Html::td(3.14)->render());
        $this->assertSame('<td></td>', Html::td(null)->render());
    }

    public function testTh(): void
    {
        $this->assertSame('<th></th>', Html::th()->render());
        $this->assertSame('<th>Hello</th>', Html::th('Hello')->render());
        $this->assertSame('<th class="red">Hello</th>', Html::th('Hello', ['class' => 'red'])->render());
        $this->assertSame('<th><span>Hello</span></th>', Html::th(Html::span('Hello'))->render());
        $this->assertSame('<th>42</th>', Html::th(42)->render());
        $this->assertSame('<th></th>', Html::th(null)->render());
    }

    public function testBr(): void
    {
        self::assertSame('<br>', Html::br()->render());
    }

    public function testHr(): void
    {
        $this->assertSame('<hr>', Html::hr()->render());
        $this->assertSame(
            '<hr class="red">',
            Html::hr(['class' => 'red'])->render(),
        );
    }

    public function testVideo(): void
    {
        $this->assertSame('<video></video>', Html::video()->render());
    }

    public function testAudio(): void
    {
        $this->assertSame('<audio></audio>', Html::audio()->render());
    }

    public function testTrack(): void
    {
        $this->assertSame('<track>', Html::track()->render());
        $this->assertSame('<track src="hi.png">', Html::track('hi.png')->render());
    }

    public function testPicture(): void
    {
        $this->assertSame('<picture></picture>', Html::picture()->render());
    }

    public function testSource(): void
    {
        $this->assertSame('<source>', Html::source()->render());
    }

    public function testCode(): void
    {
        $this->assertSame('<code></code>', Html::code()->render());
        $this->assertSame('<code>Hello</code>', Html::code('Hello')->render());
        $this->assertSame('<code class="red">Hello</code>', Html::code('Hello', ['class' => 'red'])->render());
        $this->assertSame('<code><span>Hello</span></code>', Html::code(Html::span('Hello'))->render());
    }

    public function testPre(): void
    {
        $this->assertSame('<pre></pre>', Html::pre()->render());
        $this->assertSame('<pre>Hello</pre>', Html::pre('Hello')->render());
        $this->assertSame('<pre class="red">Hello</pre>', Html::pre('Hello', ['class' => 'red'])->render());
        $this->assertSame('<pre><span>Hello</span></pre>', Html::pre(Html::span('Hello'))->render());
    }

    public static function dataRenderTagAttributes(): array
    {
        return [
            ['', []],
            ['', ['id' => null]],
            [' id="main"', ['id' => 'main']],
            [' value="1&lt;&gt;"', ['value' => '1<>']],
            [
                ' checked disabled required="yes"',
                ['checked' => true, 'disabled' => true, 'hidden' => false, 'required' => 'yes'],
            ],
            [' class="first second"', ['class' => ['first', 'second']]],
            ['', ['class' => []]],
            [' style="width: 100px; height: 200px;"', ['style' => ['width' => '100px', 'height' => '200px']]],
            [' style="width: 100px;"', ['style' => ['width' => '100px', 'color' => null]]],
            ['', ['style' => ['color' => null]]],
            [' value="42" name="position"', ['value' => 42, 'name' => 'position']],
            [
                ' id="x" class="a b" data-a="1" data-b="2" style="width: 100px;" any=\'[1,2]\'',
                [
                    'id' => 'x',
                    'class' => ['a', 'b'],
                    'data' => ['a' => 1, 'b' => 2],
                    'style' => ['width' => '100px'],
                    'any' => [1, 2],
                ],
            ],
            [
                ' data-a="0" data-b=\'[1,2]\' any="42"',
                [
                    'class' => [],
                    'style' => [],
                    'data' => ['a' => 0, 'b' => [1, 2]],
                    'any' => 42,
                ],
            ],
            [
                ' data-foo=\'[]\'',
                [
                    'data' => [
                        'foo' => [],
                    ],
                ],
            ],
            [
                '',
                [
                    'data-test1' => null,
                    'data' => [
                        'test2' => null,
                    ],
                ],
            ],
            [
                ' src="xyz" data-a="1" data-b="c"',
                ['src' => 'xyz', 'data' => ['a' => 1, 'b' => 'c']],
            ],
            [
                ' src="xyz" ng-a="1" ng-b="c"',
                ['src' => 'xyz', 'ng' => ['a' => 1, 'b' => 'c']],
            ],
            [
                ' src="xyz" data-ng-a="1" data-ng-b="c"',
                ['src' => 'xyz', 'data-ng' => ['a' => 1, 'b' => 'c']],
            ],
            [
                ' src="xyz" aria-a="1" aria-b="c"',
                ['src' => 'xyz', 'aria' => ['a' => 1, 'b' => 'c']],
            ],
            [
                ' src=\'{"a":1,"b":"It\\u0027s"}\'',
                ['src' => ['a' => 1, 'b' => "It's"]],
            ],
            'attributes with concatenated values, value: string' => [
                ' aria-describedby="hint"',
                ['aria-describedby' => 'hint'],
            ],
            'attributes with concatenated values, value: array' => [
                ' aria-describedby="hint1 hint2"',
                ['aria-describedby' => ['hint1', 'hint2']],
            ],
            'attributes with concatenated attributes, nested, value: string' => [
                ' aria-describedby="hint"',
                ['aria' => ['describedby' => 'hint']],
            ],
            'attributes with concatenated attributes, nested, value: array' => [
                ' aria-describedby="hint1 hint2"',
                ['aria' => ['describedby' => ['hint1', 'hint2']]],
            ],
        ];
    }

    #[DataProvider('dataRenderTagAttributes')]
    public function testRenderTagAttributes(string $expected, array $attributes): void
    {
        $this->assertSame($expected, Html::renderTagAttributes($attributes));
    }

    public static function dataRenderTagAttributesWithForbiddenSymbols(): iterable
    {
        return [
            [' '],
            ['"'],
            ["'"],
            ['>'],
            ['/'],
            ['='],
            ["\u{0000}"],
            ["\u{0001}"],
            ["\u{007F}"],
            ["\u{0080}"],
            ["\u{FDD0}"],
            ["\u{FDD1}"],
            ["\u{FFFE}"],
            ["\u{FFFFE}"],
            ["\u{10FFFF}"],
        ];
    }

    #[DataProvider('dataRenderTagAttributesWithForbiddenSymbols')]
    public function testRenderTagAttributesWithForbiddenSymbols(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Attribute name "' . $name . '" contains invalid character(s).');
        Html::renderTagAttributes([$name => 'test']);
    }

    public function testRenderTagAttributeWithEmptyName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Attribute name is empty.');
        Html::renderTagAttributes(['' => 'test']);
    }

    public static function dataAddCssClass(): array
    {
        return [
            0 => [['class' => 'test'], [], 'test'],
            1 => [['class' => 'test'], ['class' => 'test'], 'test'],
            2 => [['class' => 'test test2'], ['class' => 'test'], 'test2'],
            3 => [['class' => 'test test2'], ['class' => 'test test2'], 'test'],
            4 => [['class' => 'test test2'], ['class' => 'test test2'], 'test2'],
            5 => [['class' => 'test test2 test3'], ['class' => 'test test2'], 'test3'],
            6 => [['class' => 'test test2 test3'], ['class' => 'test test2 test3'], 'test2'],
            7 => [['class' => ['test', 'test2']], ['class' => ['test']], 'test2'],
            8 => [['class' => ['test', 'test2']], ['class' => ['test', 'test2']], 'test2'],
            9 => [['class' => ['test', 'test2', 'test3']], ['class' => ['test', 'test2']], ['test3']],
            10 => [['class' => 'test test2'], ['class' => 'test test'], 'test2'],
            11 => [['class' => 'test test2'], ['class' => 'test test2'], null],
            12 => [['class' => 'test test2'], ['class' => 'test test2'], [null]],
            13 => [['class' => ['t1', 't2', 't3', 't4']], ['class' => 't1 t2'], ['t3', null, 't4']],
            14 => [['id' => 'w2'], ['id' => 'w2'], null],
            15 => [['id' => 'w2'], ['id' => 'w2'], [null]],
            16 => [['id' => 'w2', 'class' => 't1'], ['id' => 'w2'], 't1'],
            17 => [['id' => 'w2', 'class' => ['t3', 2 => 't4']], ['id' => 'w2'], ['t3', null, 't4']],
            18 => [['id' => 'w2', 'class' => ['t3', 2 => 't4']], ['id' => 'w2'], ['t3', null, 't4', null]],
            19 => [['class' => ['btn-active']], [], ['btn-active' => true]],
            20 => [[], [], ['btn-active' => false]],
            21 => [['class' => ['btn', 'btn-active']], [], ['btn', 'btn-active' => true]],
            22 => [['class' => ['btn']], [], ['btn', 'btn-active' => false]],
            23 => [['class' => ['btn', 'btn-active']], ['class' => 'btn'], ['btn-active' => true]],
            24 => [['class' => 'btn'], ['class' => 'btn'], ['btn-active' => false]],
            25 => [['class' => ['btn', 'btn-active']], ['class' => 'btn'], ['btn-active' => true, 'hidden' => false]],
            26 => [['class' => ['btn']], ['class' => 'btn'], ['btn' => true]],
            27 => [['class' => ['persistent' => 'widget', 'btn', 'btn-active']], ['class' => ['persistent' => 'widget']], ['btn', 'btn-active' => true]],
            28 => [['class' => ['persistent' => 'widget', 'btn-active', 'btn']], ['class' => ['persistent' => 'widget']], ['btn-active' => true, 'btn']],
            29 => [['class' => ['persistent' => 'widget', 'btn-active', 'btn', 'btn-sm']], ['class' => ['persistent' => 'widget']], ['btn-active' => true, 'btn', 'btn-sm' => true]],
        ];
    }

    #[DataProvider('dataAddCssClass')]
    public function testAddCssClass(array $expected, array $attributes, array|string|null $class): void
    {
        Html::addCssClass($attributes, $class);
        $this->assertSame($expected, $attributes);
    }

    public function testAddCssClassWithBackedEnum(): void
    {
        $attributes = ['class' => 'test'];
        Html::addCssClass($attributes, ClassEnum::TEST_CLASS_2);
        $this->assertSame(['class' => 'test test-class-2'], $attributes);

        Html::addCssClass($attributes, IntegerEnum::A);
        $this->assertSame(['class' => 'test test-class-2'], $attributes);

        Html::addCssClass($attributes, ClassEnum::TEST_CLASS_1);
        $this->assertSame(['class' => 'test test-class-2 test-class-1'], $attributes);

        Html::addCssClass($attributes, IntegerEnum::B);
        $this->assertSame(['class' => 'test test-class-2 test-class-1'], $attributes);
    }

    /**
     * @depends testAddCssClass
     */
    public function testMergeCssClass(): void
    {
        $attributes = [
            'class' => [
                'persistent' => 'test1',
            ],
        ];
        Html::addCssClass($attributes, ['persistent' => 'test2']);
        $this->assertSame(['persistent' => 'test1'], $attributes['class']);
        Html::addCssClass($attributes, ['additional' => 'test2']);
        $this->assertSame(['persistent' => 'test1', 'additional' => 'test2'], $attributes['class']);
    }

    public function testAddCssClassArrayToString(): void
    {
        $attributes = ['class' => 'test'];

        Html::addCssClass($attributes, ['test1', 'test2']);

        $this->assertSame(
            [
                'class' => ['test', 'test1', 'test2'],
            ],
            $attributes,
        );
    }

    public function testAddCssClassWithKeyToString(): void
    {
        $attributes = ['class' => 'test_class'];

        Html::addCssClass($attributes, ['widget' => 'some_widget_class']);
        Html::addCssClass($attributes, ['widget' => 'some_other_widget_class_2']);

        $this->assertSame(
            [
                'class' => [
                    'test_class',
                    'widget' => 'some_widget_class',
                ],
            ],
            $attributes,
        );
    }

    public function testAddCssClassWithKeyToArray(): void
    {
        $attributes = ['class' => ['test_class']];

        Html::addCssClass($attributes, ['widget' => 'some_widget_class']);
        Html::addCssClass($attributes, ['widget' => 'some_other_widget_class_2']);

        $this->assertSame(
            [
                'class' => [
                    'test_class',
                    'widget' => 'some_widget_class',
                ],
            ],
            $attributes,
        );
    }

    public function testAddCssClassWithKeyToKeyArray(): void
    {
        $attributes = ['class' => ['widget' => 'test_class']];

        Html::addCssClass($attributes, ['widget' => 'some_widget_class']);
        Html::addCssClass($attributes, ['widget' => 'some_other_widget_class_2']);

        $this->assertSame(
            [
                'class' => [
                    'widget' => 'test_class',
                ],
            ],
            $attributes,
        );
    }

    public function testRemoveCssClass(): void
    {
        $attributes = ['class' => 'test test2 test3'];
        Html::removeCssClass($attributes, 'test2');
        $this->assertSame(['class' => 'test test3'], $attributes);
        Html::removeCssClass($attributes, 'test2');
        $this->assertSame(['class' => 'test test3'], $attributes);
        Html::removeCssClass($attributes, 'test');
        $this->assertSame(['class' => 'test3'], $attributes);
        Html::removeCssClass($attributes, 'test3');
        $this->assertSame([], $attributes);

        $attributes = ['class' => ['test', 'test2', 'test3']];
        Html::removeCssClass($attributes, 'test2');
        $this->assertSame(['class' => ['test', 2 => 'test3']], $attributes);
        Html::removeCssClass($attributes, 'test');
        Html::removeCssClass($attributes, 'test3');
        $this->assertSame([], $attributes);

        $attributes = [
            'class' => 'test test1 test2',
        ];
        Html::removeCssClass($attributes, ['test1', 'test2']);
        $this->assertSame(['class' => 'test'], $attributes);
    }

    #[TestWith(['width: 100px; height: 200px;', ['width' => '100px', 'height' => '200px']])]
    #[TestWith(['width: 100px; height: 200px;', ['width' => '100px', 'color' => null, 'height' => '200px']])]
    #[TestWith(['width: 0; content: ;', ['width' => '0', 'content' => '']])]
    #[TestWith([null, []])]
    #[TestWith([null, ['color' => null]])]
    #[TestWith([null, ['color' => null, 'width' => null]])]
    public function testCssStyleFromArray(?string $expected, array $style): void
    {
        $this->assertSame($expected, Html::cssStyleFromArray($style));
    }

    public function testCssStyleToArray(): void
    {
        $this->assertSame([
            'width' => '100px',
            'height' => '200px',
        ], Html::cssStyleToArray('width: 100px; height: 200px;'));
        $this->assertSame([], Html::cssStyleToArray('  '));
    }

    public function testAddCssStyle(): void
    {
        $attributes = ['style' => 'width: 100px; height: 200px;'];
        Html::addCssStyle($attributes, 'width: 110px; color: red;');
        $this->assertSame('width: 110px; height: 200px; color: red;', $attributes['style']);

        $attributes = ['style' => 'width: 100px; height: 200px;'];
        Html::addCssStyle($attributes, ['width' => '110px', 'color' => 'red']);
        $this->assertSame('width: 110px; height: 200px; color: red;', $attributes['style']);

        $attributes = ['style' => 'width: 100px; height: 200px;'];
        Html::addCssStyle($attributes, 'width: 110px; color: red;', false);
        $this->assertSame('width: 100px; height: 200px; color: red;', $attributes['style']);

        $attributes = [];
        Html::addCssStyle($attributes, 'width: 110px; color: red;');
        $this->assertSame('width: 110px; color: red;', $attributes['style']);

        $attributes = [];
        Html::addCssStyle($attributes, 'width: 110px; color: red;', false);
        $this->assertSame('width: 110px; color: red;', $attributes['style']);

        $attributes = [
            'style' => [
                'width' => '100px',
            ],
        ];
        Html::addCssStyle($attributes, ['color' => 'red'], false);
        $this->assertSame('width: 100px; color: red;', $attributes['style']);

        $attributes = ['style' => 'width: 100px; height: 200px;'];
        Html::addCssStyle($attributes, ['width' => null, 'color' => 'red']);
        $this->assertSame('width: 100px; height: 200px; color: red;', $attributes['style']);

        $attributes = ['style' => 'width: 100px; height: 200px;'];
        Html::addCssStyle($attributes, ['width' => null, 'color' => 'red'], false);
        $this->assertSame('width: 100px; height: 200px; color: red;', $attributes['style']);

        $attributes = ['style' => ['width' => null, 'color' => 'red']];
        Html::addCssStyle($attributes, ['width' => '100px']);
        $this->assertSame('width: 100px; color: red;', $attributes['style']);

        $attributes = ['style' => 'width: 100px;'];
        Html::addCssStyle($attributes, ['width' => '', 'color' => 'red']);
        $this->assertSame('width: ; color: red;', $attributes['style']);

        $attributes = [];
        Html::addCssStyle($attributes, ['width' => null]);
        $this->assertNull($attributes['style']);
    }

    public function testRemoveCssStyle(): void
    {
        $attributes = ['style' => 'width: 110px; height: 200px; color: red;'];
        Html::removeCssStyle($attributes, 'width');
        $this->assertSame('height: 200px; color: red;', $attributes['style']);
        Html::removeCssStyle($attributes, ['height']);
        $this->assertSame('color: red;', $attributes['style']);
        Html::removeCssStyle($attributes, ['color', 'background']);
        $this->assertNull($attributes['style']);

        $attributes = [];
        Html::removeCssStyle($attributes, ['color', 'background']);
        $this->assertNotTrue(array_key_exists('style', $attributes));
        $attributes = [
            'style' => [
                'color' => 'red',
                'width' => '100px',
            ],
        ];
        Html::removeCssStyle($attributes, ['color']);
        $this->assertSame('width: 100px;', $attributes['style']);
    }

    public static function dataNormalizeRegexpPattern(): array
    {
        return [
            ['', '//'],
            ['.*', '/.*/'],
            ['([a-z0-9-]+)', '/([a-z0-9-]+)/Ugimex'],
            ['([a-z0-9-]+)', '~([a-z0-9-]+)~Ugimex'],
            ['([a-z0-9-]+)', '~([a-z0-9-]+)~Ugimex', '~'],
            ['\u1F596([a-z])', '/\x{1F596}([a-z])/i'],
        ];
    }

    #[DataProvider('dataNormalizeRegexpPattern')]
    public function testNormalizeRegexpPattern(string $expected, string $regexp, ?string $delimiter = null): void
    {
        $this->assertSame($expected, Html::normalizeRegexpPattern($regexp, $delimiter));
    }

    public static function dataNormalizeRegexpPatternInvalid(): array
    {
        return [
            [''],
            ['.*'],
            ['/.*'],
            ['([a-z0-9-]+)'],
            ['/.*/i', '~'],
            ['/.*/i', '//'],
            ['/~~/i', '~~'],
        ];
    }

    #[DataProvider('dataNormalizeRegexpPatternInvalid')]
    public function testNormalizeRegexpPatternInvalid(string $regexp, ?string $delimiter = null): void
    {
        $this->expectException(InvalidArgumentException::class);
        Html::normalizeRegexpPattern($regexp, $delimiter);
    }

    public function testHtml(): void
    {
        $this->assertSame('<html></html>', Html::html()->render());
        $this->assertSame('<html>Welcome</html>', Html::html('Welcome')->render());
        $this->assertSame('<html lang="en">Welcome</html>', Html::html('Welcome', 'en')->render());
        $this->assertSame('<html id="main" lang="en">Welcome</html>', Html::html('Welcome', 'en', ['id' => 'main'])->render());
        $this->assertSame('<html><body>Welcome</body></html>', Html::html(Html::body('Welcome'))->render());
    }

    public function testBody(): void
    {
        $this->assertSame('<body></body>', Html::body()->render());
        $this->assertSame('<body>Welcome</body>', Html::body('Welcome')->render());
        $this->assertSame('<body id="main">Welcome</body>', Html::body('Welcome', ['id' => 'main'])->render());
        $this->assertSame('<body><h1>Welcome</h1></body>', Html::body(Html::h1('Welcome'))->render());
    }

    public function testArticle(): void
    {
        $this->assertSame('<article></article>', Html::article()->render());
        $this->assertSame(
            '<article>Body</article>',
            Html::article('Body')->render(),
        );
        $this->assertSame(
            '<article class="red">Body</article>',
            Html::article('Body', ['class' => 'red'])->render(),
        );
    }

    public function testSection(): void
    {
        $this->assertSame('<section></section>', Html::section()->render());
        $this->assertSame(
            '<section>Section Content</section>',
            Html::section('Section Content')->render(),
        );
        $this->assertSame(
            '<section class="red">Section Content</section>',
            Html::section('Section Content', ['class' => 'red'])->render(),
        );
    }

    public function testNav(): void
    {
        $this->assertSame('<nav></nav>', Html::nav()->render());
        $this->assertSame(
            '<nav>Navigation</nav>',
            Html::nav('Navigation')->render(),
        );
        $this->assertSame(
            '<nav class="red">Navigation</nav>',
            Html::nav('Navigation', ['class' => 'red'])->render(),
        );
    }

    public function testAside(): void
    {
        $this->assertSame('<aside></aside>', Html::aside()->render());
        $this->assertSame(
            '<aside>Hello</aside>',
            Html::aside('Hello')->render(),
        );
        $this->assertSame(
            '<aside class="red">Hello</aside>',
            Html::aside('Hello', ['class' => 'red'])->render(),
        );
    }

    public function testHgroup(): void
    {
        $this->assertSame('<hgroup></hgroup>', Html::hgroup()->render());
        $this->assertSame(
            '<hgroup>Headings</hgroup>',
            Html::hgroup('Headings')->render(),
        );
        $this->assertSame(
            '<hgroup class="red">Headings</hgroup>',
            Html::hgroup('Headings', ['class' => 'red'])->render(),
        );
    }

    public function testHeader(): void
    {
        $this->assertSame('<header></header>', Html::header()->render());
        $this->assertSame(
            '<header>The header.</header>',
            Html::header('The header.')->render(),
        );
        $this->assertSame(
            '<header class="red">The header.</header>',
            Html::header('The header.', ['class' => 'red'])->render(),
        );
    }

    public function testFooter(): void
    {
        $this->assertSame('<footer></footer>', Html::footer()->render());
        $this->assertSame(
            '<footer>The footer.</footer>',
            Html::footer('The footer.')->render(),
        );
        $this->assertSame(
            '<footer class="red">The footer.</footer>',
            Html::footer('The footer.', ['class' => 'red'])->render(),
        );
    }

    public function testAddress(): void
    {
        $this->assertSame('<address></address>', Html::address()->render());
        $this->assertSame(
            '<address>Street 111, Mount View Town.</address>',
            Html::address('Street 111, Mount View Town.')->render(),
        );
        $this->assertSame(
            '<address class="red">Street 111, Mount View Town.</address>',
            Html::address('Street 111, Mount View Town.', ['class' => 'red'])->render(),
        );
    }

    public function testAbbr(): void
    {
        $this->assertSame('<abbr></abbr>', Html::abbr()->render());
        $this->assertSame(
            '<abbr>HTML</abbr>',
            Html::abbr('HTML')->render(),
        );
        $this->assertSame(
            '<abbr class="red">HTML</abbr>',
            Html::abbr('HTML', ['class' => 'red'])->render(),
        );
    }

    public function testArea(): void
    {
        $this->assertSame('<area>', Html::area()->render());
        $this->assertSame(
            '<area alt="Example">',
            Html::area('Example')->render(),
        );
        $this->assertSame(
            '<area class="red" alt="Example">',
            Html::area('Example', ['class' => 'red'])->render(),
        );
    }

    public function testBase(): void
    {
        $this->assertSame('<base>', Html::base()->render());
        $this->assertSame(
            '<base href="https://example.com">',
            Html::base('https://example.com')->render(),
        );
        $this->assertSame(
            '<base class="red" href="https://example.com">',
            Html::base('https://example.com', ['class' => 'red'])->render(),
        );
    }

    public function testBdi(): void
    {
        $this->assertSame('<bdi></bdi>', Html::bdi()->render());
        $this->assertSame(
            '<bdi>text</bdi>',
            Html::bdi('text')->render(),
        );
        $this->assertSame(
            '<bdi class="red">text</bdi>',
            Html::bdi('text', ['class' => 'red'])->render(),
        );
    }

    public function testBdo(): void
    {
        $this->assertSame('<bdo></bdo>', Html::bdo()->render());
        $this->assertSame(
            '<bdo>text</bdo>',
            Html::bdo('text')->render(),
        );
        $this->assertSame(
            '<bdo class="red">text</bdo>',
            Html::bdo('text', ['class' => 'red'])->render(),
        );
    }

    public function testBlockquote(): void
    {
        $this->assertSame('<blockquote></blockquote>', Html::blockquote()->render());
        $this->assertSame(
            '<blockquote>Quote</blockquote>',
            Html::blockquote('Quote')->render(),
        );
        $this->assertSame(
            '<blockquote class="red">Quote</blockquote>',
            Html::blockquote('Quote', ['class' => 'red'])->render(),
        );
    }

    public function testCanvas(): void
    {
        $this->assertSame('<canvas></canvas>', Html::canvas()->render());
        $this->assertSame(
            '<canvas>Fallback</canvas>',
            Html::canvas('Fallback')->render(),
        );
        $this->assertSame(
            '<canvas class="red">Fallback</canvas>',
            Html::canvas('Fallback', ['class' => 'red'])->render(),
        );
    }

    public function testCite(): void
    {
        $this->assertSame('<cite></cite>', Html::cite()->render());
        $this->assertSame(
            '<cite>Source</cite>',
            Html::cite('Source')->render(),
        );
        $this->assertSame(
            '<cite class="red">Source</cite>',
            Html::cite('Source', ['class' => 'red'])->render(),
        );
    }

    public function testData(): void
    {
        $this->assertSame('<data></data>', Html::data()->render());
        $this->assertSame(
            '<data>Value</data>',
            Html::data('Value')->render(),
        );
        $this->assertSame(
            '<data class="red">Value</data>',
            Html::data('Value', ['class' => 'red'])->render(),
        );
    }

    public function testDd(): void
    {
        $this->assertSame('<dd></dd>', Html::dd()->render());
        $this->assertSame(
            '<dd>Definition</dd>',
            Html::dd('Definition')->render(),
        );
        $this->assertSame(
            '<dd class="red">Definition</dd>',
            Html::dd('Definition', ['class' => 'red'])->render(),
        );
    }

    public function testDel(): void
    {
        $this->assertSame('<del></del>', Html::del()->render());
        $this->assertSame(
            '<del>Removed</del>',
            Html::del('Removed')->render(),
        );
        $this->assertSame(
            '<del class="red">Removed</del>',
            Html::del('Removed', ['class' => 'red'])->render(),
        );
    }

    public function testDetails(): void
    {
        $this->assertSame('<details></details>', Html::details()->render());
        $this->assertSame(
            '<details>Content</details>',
            Html::details('Content')->render(),
        );
        $this->assertSame(
            '<details class="red">Content</details>',
            Html::details('Content', ['class' => 'red'])->render(),
        );
    }

    public function testDfn(): void
    {
        $this->assertSame('<dfn></dfn>', Html::dfn()->render());
        $this->assertSame(
            '<dfn>Term</dfn>',
            Html::dfn('Term')->render(),
        );
        $this->assertSame(
            '<dfn class="red">Term</dfn>',
            Html::dfn('Term', ['class' => 'red'])->render(),
        );
    }

    public function testDialog(): void
    {
        $this->assertSame('<dialog></dialog>', Html::dialog()->render());
        $this->assertSame(
            '<dialog>Content</dialog>',
            Html::dialog('Content')->render(),
        );
        $this->assertSame(
            '<dialog class="red">Content</dialog>',
            Html::dialog('Content', ['class' => 'red'])->render(),
        );
    }

    public function testDl(): void
    {
        $this->assertSame('<dl></dl>', Html::dl()->render());
        $this->assertSame(
            '<dl>List</dl>',
            Html::dl('List')->render(),
        );
        $this->assertSame(
            '<dl class="red">List</dl>',
            Html::dl('List', ['class' => 'red'])->render(),
        );
    }

    public function testDt(): void
    {
        $this->assertSame('<dt></dt>', Html::dt()->render());
        $this->assertSame(
            '<dt>Term</dt>',
            Html::dt('Term')->render(),
        );
        $this->assertSame(
            '<dt class="red">Term</dt>',
            Html::dt('Term', ['class' => 'red'])->render(),
        );
    }

    public function testEmbed(): void
    {
        $this->assertSame('<embed>', Html::embed()->render());
        $this->assertSame(
            '<embed src="https://example.com/video.mp4">',
            Html::embed('https://example.com/video.mp4')->render(),
        );
        $this->assertSame(
            '<embed class="red" src="https://example.com/video.mp4">',
            Html::embed('https://example.com/video.mp4', ['class' => 'red'])->render(),
        );
    }

    public function testFigcaption(): void
    {
        $this->assertSame('<figcaption></figcaption>', Html::figcaption()->render());
        $this->assertSame(
            '<figcaption>Caption</figcaption>',
            Html::figcaption('Caption')->render(),
        );
        $this->assertSame(
            '<figcaption class="red">Caption</figcaption>',
            Html::figcaption('Caption', ['class' => 'red'])->render(),
        );
    }

    public function testFigure(): void
    {
        $this->assertSame('<figure></figure>', Html::figure()->render());
        $this->assertSame(
            '<figure>Content</figure>',
            Html::figure('Content')->render(),
        );
        $this->assertSame(
            '<figure class="red">Content</figure>',
            Html::figure('Content', ['class' => 'red'])->render(),
        );
    }

    public function testHead(): void
    {
        $this->assertSame('<head></head>', Html::head()->render());
        $this->assertSame(
            '<head>Meta</head>',
            Html::head('Meta')->render(),
        );
        $this->assertSame(
            '<head class="red">Meta</head>',
            Html::head('Meta', ['class' => 'red'])->render(),
        );
    }

    public function testIframe(): void
    {
        $this->assertSame('<iframe></iframe>', Html::iframe()->render());
        $this->assertSame(
            '<iframe src="https://example.com"></iframe>',
            Html::iframe('https://example.com')->render(),
        );
        $this->assertSame(
            '<iframe class="red" src="https://example.com"></iframe>',
            Html::iframe('https://example.com', ['class' => 'red'])->render(),
        );
    }

    public function testIns(): void
    {
        $this->assertSame('<ins></ins>', Html::ins()->render());
        $this->assertSame(
            '<ins>Added</ins>',
            Html::ins('Added')->render(),
        );
        $this->assertSame(
            '<ins class="red">Added</ins>',
            Html::ins('Added', ['class' => 'red'])->render(),
        );
    }

    public function testKbd(): void
    {
        $this->assertSame('<kbd></kbd>', Html::kbd()->render());
        $this->assertSame(
            '<kbd>Ctrl+C</kbd>',
            Html::kbd('Ctrl+C')->render(),
        );
        $this->assertSame(
            '<kbd class="red">Ctrl+C</kbd>',
            Html::kbd('Ctrl+C', ['class' => 'red'])->render(),
        );
    }

    public function testMain(): void
    {
        $this->assertSame('<main></main>', Html::main()->render());
        $this->assertSame(
            '<main>Content</main>',
            Html::main('Content')->render(),
        );
        $this->assertSame(
            '<main class="red">Content</main>',
            Html::main('Content', ['class' => 'red'])->render(),
        );
    }

    public function testMap(): void
    {
        $this->assertSame('<map></map>', Html::map()->render());
        $this->assertSame(
            '<map>Area</map>',
            Html::map('Area')->render(),
        );
        $this->assertSame(
            '<map class="red">Area</map>',
            Html::map('Area', ['class' => 'red'])->render(),
        );
    }

    public function testMark(): void
    {
        $this->assertSame('<mark></mark>', Html::mark()->render());
        $this->assertSame(
            '<mark>Highlight</mark>',
            Html::mark('Highlight')->render(),
        );
        $this->assertSame(
            '<mark class="red">Highlight</mark>',
            Html::mark('Highlight', ['class' => 'red'])->render(),
        );
    }

    public function testMenu(): void
    {
        $this->assertSame('<menu></menu>', Html::menu()->render());
        $this->assertSame(
            '<menu class="red"></menu>',
            Html::menu(['class' => 'red'])->render(),
        );
    }

    public function testMeter(): void
    {
        $this->assertSame('<meter></meter>', Html::meter()->render());
        $this->assertSame(
            '<meter>Value</meter>',
            Html::meter('Value')->render(),
        );
        $this->assertSame(
            '<meter class="red">Value</meter>',
            Html::meter('Value', ['class' => 'red'])->render(),
        );
    }

    public function testObject(): void
    {
        $this->assertSame('<object></object>', Html::object()->render());
        $this->assertSame(
            '<object>Applet</object>',
            Html::object('Applet')->render(),
        );
        $this->assertSame(
            '<object class="red">Applet</object>',
            Html::object('Applet', ['class' => 'red'])->render(),
        );
    }

    public function testOutput(): void
    {
        $this->assertSame('<output></output>', Html::output()->render());
        $this->assertSame(
            '<output>Result</output>',
            Html::output('Result')->render(),
        );
        $this->assertSame(
            '<output class="red">Result</output>',
            Html::output('Result', ['class' => 'red'])->render(),
        );
    }

    public function testProgress(): void
    {
        $this->assertSame('<progress></progress>', Html::progress()->render());
        $this->assertSame(
            '<progress>Loading</progress>',
            Html::progress('Loading')->render(),
        );
        $this->assertSame(
            '<progress class="red">Loading</progress>',
            Html::progress('Loading', ['class' => 'red'])->render(),
        );
    }

    public function testQ(): void
    {
        $this->assertSame('<q></q>', Html::q()->render());
        $this->assertSame(
            '<q>Quote</q>',
            Html::q('Quote')->render(),
        );
        $this->assertSame(
            '<q class="red">Quote</q>',
            Html::q('Quote', ['class' => 'red'])->render(),
        );
    }

    public function testRp(): void
    {
        $this->assertSame('<rp></rp>', Html::rp()->render());
        $this->assertSame(
            '<rp>Fallback</rp>',
            Html::rp('Fallback')->render(),
        );
        $this->assertSame(
            '<rp class="red">Fallback</rp>',
            Html::rp('Fallback', ['class' => 'red'])->render(),
        );
    }

    public function testRt(): void
    {
        $this->assertSame('<rt></rt>', Html::rt()->render());
        $this->assertSame(
            '<rt>Annotation</rt>',
            Html::rt('Annotation')->render(),
        );
        $this->assertSame(
            '<rt class="red">Annotation</rt>',
            Html::rt('Annotation', ['class' => 'red'])->render(),
        );
    }

    public function testRuby(): void
    {
        $this->assertSame('<ruby></ruby>', Html::ruby()->render());
        $this->assertSame(
            '<ruby>Base</ruby>',
            Html::ruby('Base')->render(),
        );
        $this->assertSame(
            '<ruby class="red">Base</ruby>',
            Html::ruby('Base', ['class' => 'red'])->render(),
        );
    }

    public function testS(): void
    {
        $this->assertSame('<s></s>', Html::s()->render());
        $this->assertSame(
            '<s>Strikethrough</s>',
            Html::s('Strikethrough')->render(),
        );
        $this->assertSame(
            '<s class="red">Strikethrough</s>',
            Html::s('Strikethrough', ['class' => 'red'])->render(),
        );
    }

    public function testSamp(): void
    {
        $this->assertSame('<samp></samp>', Html::samp()->render());
        $this->assertSame(
            '<samp>Output</samp>',
            Html::samp('Output')->render(),
        );
        $this->assertSame(
            '<samp class="red">Output</samp>',
            Html::samp('Output', ['class' => 'red'])->render(),
        );
    }

    public function testSearch(): void
    {
        $this->assertSame('<search></search>', Html::search()->render());
        $this->assertSame(
            '<search>Results</search>',
            Html::search('Results')->render(),
        );
        $this->assertSame(
            '<search class="red">Results</search>',
            Html::search('Results', ['class' => 'red'])->render(),
        );
    }

    public function testSlot(): void
    {
        $this->assertSame('<slot></slot>', Html::slot()->render());
        $this->assertSame(
            '<slot>Fallback</slot>',
            Html::slot('Fallback')->render(),
        );
        $this->assertSame(
            '<slot class="red">Fallback</slot>',
            Html::slot('Fallback', ['class' => 'red'])->render(),
        );
    }

    public function testSub(): void
    {
        $this->assertSame('<sub></sub>', Html::sub()->render());
        $this->assertSame(
            '<sub>Subscript</sub>',
            Html::sub('Subscript')->render(),
        );
        $this->assertSame(
            '<sub class="red">Subscript</sub>',
            Html::sub('Subscript', ['class' => 'red'])->render(),
        );
    }

    public function testSummary(): void
    {
        $this->assertSame('<summary></summary>', Html::summary()->render());
        $this->assertSame(
            '<summary>Summary</summary>',
            Html::summary('Summary')->render(),
        );
        $this->assertSame(
            '<summary class="red">Summary</summary>',
            Html::summary('Summary', ['class' => 'red'])->render(),
        );
    }

    public function testSup(): void
    {
        $this->assertSame('<sup></sup>', Html::sup()->render());
        $this->assertSame(
            '<sup>Superscript</sup>',
            Html::sup('Superscript')->render(),
        );
        $this->assertSame(
            '<sup class="red">Superscript</sup>',
            Html::sup('Superscript', ['class' => 'red'])->render(),
        );
    }

    public function testTemplate(): void
    {
        $this->assertSame('<template></template>', Html::template()->render());
        $this->assertSame(
            '<template>Content</template>',
            Html::template('Content')->render(),
        );
        $this->assertSame(
            '<template class="red">Content</template>',
            Html::template('Content', ['class' => 'red'])->render(),
        );
    }

    public function testTime(): void
    {
        $this->assertSame('<time></time>', Html::time()->render());
        $this->assertSame(
            '<time>2024</time>',
            Html::time('2024')->render(),
        );
        $this->assertSame(
            '<time class="red">2024</time>',
            Html::time('2024', ['class' => 'red'])->render(),
        );
    }

    public function testU(): void
    {
        $this->assertSame('<u></u>', Html::u()->render());
        $this->assertSame(
            '<u>Underline</u>',
            Html::u('Underline')->render(),
        );
        $this->assertSame(
            '<u class="red">Underline</u>',
            Html::u('Underline', ['class' => 'red'])->render(),
        );
    }

    public function testVar(): void
    {
        $this->assertSame('<var></var>', Html::var()->render());
        $this->assertSame(
            '<var>x</var>',
            Html::var('x')->render(),
        );
        $this->assertSame(
            '<var class="red">x</var>',
            Html::var('x', ['class' => 'red'])->render(),
        );
    }

    public function testWbr(): void
    {
        $this->assertSame('<wbr>', Html::wbr()->render());
    }
}
