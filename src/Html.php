<?php

declare(strict_types=1);

namespace Yiisoft\Html;

use BackedEnum;
use InvalidArgumentException;
use JsonException;
use Stringable;
use Yiisoft\Html\Tag\A;
use Yiisoft\Html\Tag\Abbr;
use Yiisoft\Html\Tag\Address;
use Yiisoft\Html\Tag\Area;
use Yiisoft\Html\Tag\Article;
use Yiisoft\Html\Tag\Aside;
use Yiisoft\Html\Tag\Audio;
use Yiisoft\Html\Tag\B;
use Yiisoft\Html\Tag\Base;
use Yiisoft\Html\Tag\Bdi;
use Yiisoft\Html\Tag\Bdo;
use Yiisoft\Html\Tag\Blockquote;
use Yiisoft\Html\Tag\Body;
use Yiisoft\Html\Tag\Br;
use Yiisoft\Html\Tag\Button;
use Yiisoft\Html\Tag\Canvas;
use Yiisoft\Html\Tag\Caption;
use Yiisoft\Html\Tag\Cite;
use Yiisoft\Html\Tag\Code;
use Yiisoft\Html\Tag\Col;
use Yiisoft\Html\Tag\Colgroup;
use Yiisoft\Html\Tag\CustomTag;
use Yiisoft\Html\Tag\Data;
use Yiisoft\Html\Tag\Datalist;
use Yiisoft\Html\Tag\Dd;
use Yiisoft\Html\Tag\Del;
use Yiisoft\Html\Tag\Details;
use Yiisoft\Html\Tag\Dfn;
use Yiisoft\Html\Tag\Dialog;
use Yiisoft\Html\Tag\Div;
use Yiisoft\Html\Tag\Dl;
use Yiisoft\Html\Tag\Dt;
use Yiisoft\Html\Tag\Em;
use Yiisoft\Html\Tag\Embed;
use Yiisoft\Html\Tag\Fieldset;
use Yiisoft\Html\Tag\Figcaption;
use Yiisoft\Html\Tag\Figure;
use Yiisoft\Html\Tag\Footer;
use Yiisoft\Html\Tag\Form;
use Yiisoft\Html\Tag\H1;
use Yiisoft\Html\Tag\H2;
use Yiisoft\Html\Tag\H3;
use Yiisoft\Html\Tag\H4;
use Yiisoft\Html\Tag\H5;
use Yiisoft\Html\Tag\H6;
use Yiisoft\Html\Tag\Head;
use Yiisoft\Html\Tag\Header;
use Yiisoft\Html\Tag\Hgroup;
use Yiisoft\Html\Tag\Hr;
use Yiisoft\Html\Tag\I;
use Yiisoft\Html\Tag\Iframe;
use Yiisoft\Html\Tag\Img;
use Yiisoft\Html\Tag\Input;
use Yiisoft\Html\Tag\Input\Checkbox;
use Yiisoft\Html\Tag\Input\Color;
use Yiisoft\Html\Tag\Input\File;
use Yiisoft\Html\Tag\Input\Radio;
use Yiisoft\Html\Tag\Input\Range;
use Yiisoft\Html\Tag\Ins;
use Yiisoft\Html\Tag\Kbd;
use Yiisoft\Html\Tag\Label;
use Yiisoft\Html\Tag\Legend;
use Yiisoft\Html\Tag\Li;
use Yiisoft\Html\Tag\Link;
use Yiisoft\Html\Tag\Main;
use Yiisoft\Html\Tag\Map;
use Yiisoft\Html\Tag\Mark;
use Yiisoft\Html\Tag\Menu;
use Yiisoft\Html\Tag\Meta;
use Yiisoft\Html\Tag\Meter;
use Yiisoft\Html\Tag\Nav;
use Yiisoft\Html\Tag\Noscript;
use Yiisoft\Html\Tag\ObjectTag;
use Yiisoft\Html\Tag\Ol;
use Yiisoft\Html\Tag\Optgroup;
use Yiisoft\Html\Tag\Option;
use Yiisoft\Html\Tag\Output;
use Yiisoft\Html\Tag\P;
use Yiisoft\Html\Tag\Picture;
use Yiisoft\Html\Tag\Pre;
use Yiisoft\Html\Tag\Progress;
use Yiisoft\Html\Tag\Q;
use Yiisoft\Html\Tag\Rp;
use Yiisoft\Html\Tag\Rt;
use Yiisoft\Html\Tag\Ruby;
use Yiisoft\Html\Tag\S;
use Yiisoft\Html\Tag\Samp;
use Yiisoft\Html\Tag\Script;
use Yiisoft\Html\Tag\Search;
use Yiisoft\Html\Tag\Section;
use Yiisoft\Html\Tag\Select;
use Yiisoft\Html\Tag\Slot;
use Yiisoft\Html\Tag\Small;
use Yiisoft\Html\Tag\Source;
use Yiisoft\Html\Tag\Span;
use Yiisoft\Html\Tag\Strong;
use Yiisoft\Html\Tag\Style;
use Yiisoft\Html\Tag\Sub;
use Yiisoft\Html\Tag\Summary;
use Yiisoft\Html\Tag\Sup;
use Yiisoft\Html\Tag\Table;
use Yiisoft\Html\Tag\Tbody;
use Yiisoft\Html\Tag\Td;
use Yiisoft\Html\Tag\Template;
use Yiisoft\Html\Tag\Textarea;
use Yiisoft\Html\Tag\Tfoot;
use Yiisoft\Html\Tag\Th;
use Yiisoft\Html\Tag\Thead;
use Yiisoft\Html\Tag\Time;
use Yiisoft\Html\Tag\Title;
use Yiisoft\Html\Tag\Tr;
use Yiisoft\Html\Tag\Track;
use Yiisoft\Html\Tag\U;
use Yiisoft\Html\Tag\Ul;
use Yiisoft\Html\Tag\VarTag;
use Yiisoft\Html\Tag\Video;
use Yiisoft\Html\Tag\Wbr;
use Yiisoft\Html\Widget\CheckboxList\CheckboxList;
use Yiisoft\Html\Widget\RadioList\RadioList;
use Yiisoft\Json\Json;

use function count;
use function in_array;
use function is_array;
use function is_bool;
use function is_int;
use function is_string;
use function strlen;
use function array_key_exists;

use const ENT_HTML5;
use const ENT_NOQUOTES;
use const ENT_QUOTES;
use const ENT_SUBSTITUTE;
use const PREG_SPLIT_NO_EMPTY;

/**
 * Html provides a set of static methods for generating commonly used HTML tags.
 *
 * Nearly all the methods in this class allow setting additional HTML attributes for the HTML tags they generate.
 * You can specify, for example, `class`, `style` or `id` for an HTML element using the `$attributes` parameter. See the
 * documentation of the {@see tag()} method for more details.
 */
final class Html
{
    /**
     * List of tag attributes that should be specially handled when their values are of array type.
     * In particular, if the value of the `data` attribute is `['name' => 'xyz', 'age' => 13]`, two attributes will be
     * generated instead of one: `data-name="xyz" data-age="13"`.
     */
    private const DATA_ATTRIBUTES = ['data', 'data-ng', 'ng', 'aria'];

    /**
     * List of tag attributes which values should be concatenated with space.
     * In particular, if the value of the attribute with the name `attribute` is `['value1', 'value2']`, the result will
     * be `attribute="value1 value2"`.
     */
    private const ATTRIBUTES_WITH_CONCATENATED_VALUES = ['class', 'aria-describedby'];

    /**
     * Generates a unique sequential ID composed of the given prefix, an `hrtime(true)` timestamp,
     * and a counter that increments with each call sharing the same timestamp.
     *
     * @param string $prefix Prefix to prepend to the generated ID.
     *
     * @return non-empty-string Autogenerated ID.
     *
     * @see https://github.com/yiisoft/html/blob/master/docs/testing-id-generation.md for controlling ID generation in
     * tests.
     */
    public static function generateId(string $prefix = 'i'): string
    {
        return IdGenerator::generate($prefix);
    }

    /**
     * Encodes special characters into HTML entities for use as a tag content
     * i.e. `<div>tag content</div>`.
     * Characters encoded are: &, <, >.
     *
     * @param mixed $content The content to be encoded.
     * @param bool $doubleEncode If already encoded entities should be encoded.
     * @param string $encoding The encoding to use, defaults to "UTF-8".
     *
     * @return string Encoded content.
     *
     * @link https://html.spec.whatwg.org/#data-state
     */
    public static function encode(mixed $content, bool $doubleEncode = true, string $encoding = 'UTF-8'): string
    {
        return htmlspecialchars(
            // @phpstan-ignore-next-line cast.string (Any content is cast to string as is, that is the purpose of the method)
            (string) $content,
            ENT_NOQUOTES | ENT_SUBSTITUTE | ENT_HTML5,
            $encoding,
            $doubleEncode,
        );
    }

    /**
     * Encodes special characters into HTML entities for use as HTML tag unquoted attribute value
     * i.e. `<input value=my-value>`.
     * Characters encoded are: &, <, >, ", ', `, =, tab, space, U+000A (form feed), U+0000 (null).
     *
     * @param mixed $value The attribute value to be encoded.
     * @param bool $doubleEncode If already encoded entities should be encoded.
     * @param string $encoding The encoding to use, defaults to "UTF-8".
     *
     * @return string Encoded attribute value.
     *
     * @link https://html.spec.whatwg.org/#attribute-value-(unquoted)-state
     * @link https://html.spec.whatwg.org/#attribute-value-(single-quoted)-state
     * @link https://html.spec.whatwg.org/#attribute-value-(double-quoted)-state
     */
    public static function encodeUnquotedAttribute(
        mixed $value,
        bool $doubleEncode = true,
        string $encoding = 'UTF-8',
    ): string {
        $value = htmlspecialchars(
            // @phpstan-ignore-next-line cast.string (Attribute values are cast to string as is)
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5,
            $encoding,
            $doubleEncode,
        );

        return strtr($value, [
            "\t" => '&Tab;', // U+0009 CHARACTER TABULATION (tab)
            "\n" => '&NewLine;', // U+000A LINE FEED (LF)
            "\u{000c}" => '&#12;', // U+000C FORM FEED (FF)
            "\u{0000}" => '&#0;', // U+0000 NULL
            ' ' => '&#32;', // U+0020 SPACE
            '=' => '&equals;', // U+003D EQUALS SIGN (=)
            '`' => '&grave;', // U+0060 GRAVE ACCENT (`)
        ]);
    }

    /**
     * Encodes special characters into HTML entities for use as HTML tag quoted attribute value
     * i.e. `<input value="my-value">`.
     * Characters encoded are: &, <, >, ", ', U+0000 (null).
     *
     * @param mixed $value The attribute value to be encoded.
     * @param bool $doubleEncode If already encoded entities should be encoded.
     * @param string $encoding The encoding to use, defaults to "UTF-8".
     *
     * @return string Encoded attribute value.
     *
     * @link https://html.spec.whatwg.org/#attribute-value-(single-quoted)-state
     * @link https://html.spec.whatwg.org/#attribute-value-(double-quoted)-state
     */
    public static function encodeAttribute(mixed $value, bool $doubleEncode = true, string $encoding = 'UTF-8'): string
    {
        $value = htmlspecialchars(
            // @phpstan-ignore-next-line cast.string (Attribute values are cast to string as is)
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5,
            $encoding,
            $doubleEncode,
        );

        return strtr($value, [
            "\u{0000}" => '&#0;', // U+0000 NULL
        ]);
    }

    /**
     * Escape special characters for use as JavaScript string value in a `<script>` tag:
     *
     * ```
     * <script>
     *     window.myVar = "<?= Html::escapeJavaScriptStringValue($myVar) ?>";
     * </script>
     * ```
     *
     * @param mixed $value JavaScript string.
     *
     * @return string Escaped JavaScript string.
     */
    public static function escapeJavaScriptStringValue(mixed $value): string
    {
        // @phpstan-ignore-next-line cast.string (JavaScript values are cast to string as is)
        return strtr((string) $value, [
            '/' => '\/',
            '"' => '\"',
            "'" => "\'",
            '\\' => '\\\\',
        ]);
    }

    /**
     * Generates a complete HTML tag.
     *
     * @see CustomTag
     *
     * @param non-empty-string $name The tag name.
     * @param string|Stringable|int|float|null $content The tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function tag(string $name, string|Stringable|int|float|null $content = '', array $attributes = []): CustomTag
    {
        $tag = new CustomTag($name);
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a normal HTML tag.
     *
     * @see CustomTag
     *
     * @param non-empty-string $name The tag name.
     * @param string|Stringable|int|float|null $content The tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function normalTag(string $name, string|Stringable|int|float|null $content = '', array $attributes = []): CustomTag
    {
        $tag = (new CustomTag($name))->normal();
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a void HTML tag.
     *
     * @see CustomTag
     *
     * @param non-empty-string $name The tag name.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function voidTag(string $name, array $attributes = []): CustomTag
    {
        $tag = (new CustomTag($name))->void();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a start tag.
     *
     * @see self::closeTag()
     *
     * @param string $name The tag name.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function openTag(string $name, array $attributes = []): string
    {
        return '<' . $name . self::renderTagAttributes($attributes) . '>';
    }

    /**
     * Generates an end tag.
     *
     * @see self::openTag()
     *
     * @param string $name The tag name.
     */
    public static function closeTag(string $name): string
    {
        return "</$name>";
    }

    /**
     * Generates a {@see Style} tag.
     *
     * @param string|Stringable $content The style content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function style(string|Stringable $content = '', array $attributes = []): Style
    {
        $tag = new Style();
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Script} tag.
     *
     * @param string|Stringable $content The script content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function script(string|Stringable $content = '', array $attributes = []): Script
    {
        $tag = new Script();
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Noscript} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     */
    public static function noscript(string|Stringable|int|float|null $content = ''): Noscript
    {
        $tag = new Noscript();
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Title} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function title(string|Stringable|int|float|null $content = '', array $attributes = []): Title
    {
        $tag = new Title();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Meta} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function meta(array $attributes = []): Meta
    {
        $tag = new Meta();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Link} tag.
     *
     * @param string|null $url The destination of the link.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function link(?string $url = null, array $attributes = []): Link
    {
        $tag = new Link();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        if ($url !== null) {
            $tag = $tag->url($url);
        }
        return $tag;
    }

    /**
     * Generates a {@see Link} tag that refers to an CSS file.
     *
     * @param string $url The URL of the CSS file.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function cssFile(string $url, array $attributes = []): Link
    {
        $tag = Link::toCssFile($url);
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Script} tag that refers to a JavaScript file.
     *
     * @param string $url The URL of the JavaScript file.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function javaScriptFile(string $url, array $attributes = []): Script
    {
        $tag = (new Script())->url($url);
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a hyperlink tag.
     *
     * @param string|Stringable|int|float|null $content The tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     *
     * @see A
     */
    public static function a(string|Stringable|int|float|null $content = '', ?string $url = null, array $attributes = []): A
    {
        $tag = new A();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if ($url !== null) {
            $tag = $tag->url($url);
        }
        return $tag;
    }

    /**
     * Generates a mailto hyperlink tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     *
     * @see A
     */
    public static function mailto(string|Stringable|int|float|null $content, ?string $mail = null, array $attributes = []): A
    {
        $tag = (new A())
            ->content($content)
            ->mailto($mail ?? ($content === null ? null : (string) $content));
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates an {@see Img} tag.
     *
     * @param string|null $url The image URL.
     * @param string|null $alt Alt text.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function img(?string $url = null, ?string $alt = '', array $attributes = []): Img
    {
        $tag = new Img();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        if ($url !== null) {
            $tag = $tag->src($url);
        }
        if ($alt !== null) {
            $tag = $tag->alt($alt);
        }
        return $tag;
    }

    /**
     * Generates a {@see Fieldset} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function fieldset(array $attributes = []): Fieldset
    {
        $tag = new Fieldset();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Form} tag.
     *
     * @param string|null $action The URL to use for form submission.
     * @param string|null $method The method attribute value.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function form(?string $action = null, ?string $method = null, array $attributes = []): Form
    {
        $tag = new Form();
        if ($action !== null) {
            $attributes['action'] = $action;
        }
        if ($method !== null) {
            $attributes['method'] = $method;
        }
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Label} tag.
     *
     * @param string|Stringable|int|float|null $content Label text.
     * @param string|null $for The ID of the HTML element that this label is associated with.
     * If this is null, the "for" attribute will not be generated.
     */
    public static function label(string|Stringable|int|float|null $content = '', ?string $for = null): Label
    {
        $tag = new Label();
        if ($for !== null) {
            $tag = $tag->forId($for);
        }
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        return $tag;
    }

    /**
     * Generates a {@see Legend} tag.
     *
     * @param string|Stringable|int|float|null $content The tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function legend(string|Stringable|int|float|null $content = '', array $attributes = []): Legend
    {
        $tag = new Legend();
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a button tag.
     *
     * @see Button::button()
     *
     * @param string|Stringable|int|float|null $content The content enclosed within the button tag.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function button(string|Stringable|int|float|null $content = 'Button', array $attributes = []): Button
    {
        $tag = Button::button($content);
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a submit button tag.
     *
     * @see Button::submit()
     *
     * @param string|Stringable|int|float|null $content The content enclosed within the button tag.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function submitButton(string|Stringable|int|float|null $content = 'Submit', array $attributes = []): Button
    {
        $tag = Button::submit($content);
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a reset button tag.
     *
     * @see Button::reset()
     *
     * @param string|Stringable|int|float|null $content The content enclosed within the button tag.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function resetButton(string|Stringable|int|float|null $content = 'Reset', array $attributes = []): Button
    {
        $tag = Button::reset($content);
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates an {@see Input} type of the given type.
     *
     * @param string $type The type attribute.
     * @param string|null $name The name attribute. If it is `null`, the name attribute will not be generated.
     * @param bool|float|int|string|Stringable|null $value The value attribute. If it is `null`, the value
     * attribute will not be generated.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function input(
        string $type,
        ?string $name = null,
        bool|float|int|string|Stringable|null $value = null,
        array $attributes = [],
    ): Input {
        $tag = (new Input())->type($type);
        if ($name !== null) {
            $tag = $tag->name($name);
        }
        if ($value !== null) {
            $tag = $tag->value($value);
        }
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates an {@see Input} button.
     *
     * @see Input::button()
     *
     * @param string|null $label The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function buttonInput(?string $label = 'Button', array $attributes = []): Input
    {
        $tag = Input::button($label);
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates submit {@see Input} button.
     *
     * @see Input::submitButton()
     *
     * @param string|null $label The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function submitInput(?string $label = 'Submit', array $attributes = []): Input
    {
        $tag = Input::submitButton($label);
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a reset {@see Input} button.
     *
     * @see Input::resetButton()
     *
     * @param string|null $label The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function resetInput(?string $label = 'Reset', array $attributes = []): Input
    {
        $tag = Input::resetButton($label);
        if (!empty($attributes)) {
            $tag = $tag->addAttributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a text {@see Input} field.
     *
     * @param string|null $name The name attribute.
     * @param bool|float|int|string|Stringable|null $value The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function textInput(
        ?string $name = null,
        bool|float|int|string|Stringable|null $value = null,
        array $attributes = [],
    ): Input {
        $tag = Input::text($name, $value);
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a hidden input field.
     *
     * @see Input::hidden()
     *
     * @param string|null $name The name attribute.
     * @param bool|float|int|string|Stringable|null $value The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function hiddenInput(
        ?string $name = null,
        bool|float|int|string|Stringable|null $value = null,
        array $attributes = [],
    ): Input {
        $tag = Input::hidden($name, $value);
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a password input field.
     *
     * @see Input::password()
     *
     * @param string|null $name The name attribute.
     * @param bool|float|int|string|Stringable|null $value The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function passwordInput(
        ?string $name = null,
        bool|float|int|string|Stringable|null $value = null,
        array $attributes = [],
    ): Input {
        $tag = Input::password($name, $value);
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a file input field.
     *
     * To use a file input field, you should set the enclosing form's "enctype" attribute to be "multipart/form-data".
     * After the form is submitted, the uploaded file information can be obtained via $_FILES[$name]
     * (see PHP documentation).
     *
     * @see Input::file()
     *
     * @param string|null $name The name attribute.
     * @param bool|float|int|string|Stringable|null $value The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function file(
        ?string $name = null,
        bool|float|int|string|Stringable|null $value = null,
        array $attributes = [],
    ): File {
        $tag = Input::file($name, $value);
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a radio button {@see Input}.
     *
     * @see Input::radio()
     *
     * @param string|null $name The name attribute.
     * @param bool|float|int|string|Stringable|null $value The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function radio(
        ?string $name = null,
        bool|float|int|string|Stringable|null $value = null,
        array $attributes = [],
    ): Radio {
        $tag = Input::radio($name, $value);
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a range {@see Range}.
     *
     * @see Input::range()
     *
     * @param string|null $name The name attribute.
     * @param float|int|string|Stringable|null $value The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function range(
        ?string $name = null,
        float|int|string|Stringable|null $value = null,
        array $attributes = [],
    ): Range {
        $tag = Input::range($name, $value);
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a color {@see Input} field.
     *
     * @see Input::color()
     *
     * @param string|null $name The name attribute.
     * @param string|Stringable|null $value The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function color(
        ?string $name = null,
        string|Stringable|null $value = null,
        array $attributes = [],
    ): Color {
        $tag = Input::color($name, $value);
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a checkbox {@see Input}.
     *
     * @see Input::checkbox()
     *
     * @param string|null $name The name attribute.
     * @param bool|float|int|string|Stringable|null $value The value attribute.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function checkbox(
        ?string $name = null,
        bool|float|int|string|Stringable|null $value = null,
        array $attributes = [],
    ): Checkbox {
        $tag = Input::checkbox($name, $value);
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a {@see Textarea} input.
     *
     * @param string|null $name The input name.
     * @param string|string[]|Stringable|null $value The input value.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function textarea(?string $name = null, string|Stringable|array|null $value = null, array $attributes = []): Textarea
    {
        $tag = new Textarea();
        if ($name !== null) {
            $tag = $tag->name($name);
        }
        if (!empty($value)) {
            $tag = $tag->value($value);
        }
        return $attributes === [] ? $tag : $tag->addAttributes($attributes);
    }

    /**
     * Generates a {@see Select} tag.
     *
     * @param string|null $name The name attribute
     */
    public static function select(?string $name = null): Select
    {
        $tag = new Select();
        if ($name !== null) {
            $tag = $tag->name($name);
        }
        return $tag;
    }

    /**
     * Generates a {@see Optgroup} tag.
     */
    public static function optgroup(): Optgroup
    {
        return new Optgroup();
    }

    /**
     * Generates a {@see Option} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param bool|float|int|string|Stringable|null $value The value attribute.
     */
    public static function option(
        string|Stringable|int|float|null $content = '',
        bool|float|int|string|Stringable|null $value = null,
    ): Option {
        $tag = new Option();
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if ($value !== null) {
            $tag = $tag->value($value);
        }
        return $tag;
    }

    /**
     * Generates a list of checkboxes.
     *
     * @see CheckboxList
     */
    public static function checkboxList(string $name): CheckboxList
    {
        return new CheckboxList($name);
    }

    /**
     * Generates a list of radio buttons.
     *
     * @see RadioList
     */
    public static function radioList(string $name): RadioList
    {
        return new RadioList($name);
    }

    /**
     * Generates a {@see Div} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function div(string|Stringable|int|float|null $content = '', array $attributes = []): Div
    {
        $tag = new Div();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Code} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content. If content includes HTML tags or special characters like `<`, `>`,
     * or `&`, and you want them to be displayed as plain text, you need to enable encoding by calling `->encode(true)`.
     * This ensures they are not interpreted as actual HTML.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function code(string|Stringable|int|float|null $content = '', array $attributes = []): Code
    {
        $tag = new Code();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Pre} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content. If content includes HTML tags or special characters like `<`, `>`,
     * or `&`, and you want them to be displayed as plain text, you need to enable encoding by calling `->encode(true)`.
     * This ensures they are not interpreted as actual HTML.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function pre(string|Stringable|int|float|null $content = '', array $attributes = []): Pre
    {
        $tag = new Pre();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Span} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function span(string|Stringable|int|float|null $content = '', array $attributes = []): Span
    {
        $tag = new Span();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Em} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function em(string|Stringable|int|float|null $content = '', array $attributes = []): Em
    {
        $tag = new Em();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Strong} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function strong(string|Stringable|int|float|null $content = '', array $attributes = []): Strong
    {
        $tag = new Strong();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Small} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function small(string|Stringable|int|float|null $content = '', array $attributes = []): Small
    {
        $tag = new Small();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see B} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function b(string|Stringable|int|float|null $content = '', array $attributes = []): B
    {
        $tag = new B();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see I} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function i(string|Stringable|int|float|null $content = '', array $attributes = []): I
    {
        $tag = new I();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see H1} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function h1(string|Stringable|int|float|null $content = '', array $attributes = []): H1
    {
        $tag = new H1();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see H2} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function h2(string|Stringable|int|float|null $content = '', array $attributes = []): H2
    {
        $tag = new H2();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see H3} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function h3(string|Stringable|int|float|null $content = '', array $attributes = []): H3
    {
        $tag = new H3();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see H4} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function h4(string|Stringable|int|float|null $content = '', array $attributes = []): H4
    {
        $tag = new H4();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see H5} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function h5(string|Stringable|int|float|null $content = '', array $attributes = []): H5
    {
        $tag = new H5();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see H6} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function h6(string|Stringable|int|float|null $content = '', array $attributes = []): H6
    {
        $tag = new H6();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see P} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function p(string|Stringable|int|float|null $content = '', array $attributes = []): P
    {
        $tag = new P();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Ul} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function ul(array $attributes = []): Ul
    {
        $tag = new Ul();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Ol} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function ol(array $attributes = []): Ol
    {
        $tag = new Ol();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Li} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function li(string|Stringable|int|float|null $content = '', array $attributes = []): Li
    {
        $tag = new Li();

        if ($attributes !== []) {
            $tag = $tag->attributes($attributes);
        }

        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Datalist} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function datalist(array $attributes = []): Datalist
    {
        $tag = new Datalist();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Caption} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function caption(string|Stringable|int|float|null $content = '', array $attributes = []): Caption
    {
        $tag = new Caption();
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if ($attributes !== []) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Col} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function col(array $attributes = []): Col
    {
        $tag = new Col();
        return $attributes === [] ? $tag : $tag->attributes($attributes);
    }

    /**
     * Generates a {@see Colgroup} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function colgroup(array $attributes = []): Colgroup
    {
        $tag = new Colgroup();
        return $attributes === [] ? $tag : $tag->attributes($attributes);
    }

    /**
     * Generates a {@see Table} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function table(array $attributes = []): Table
    {
        $tag = new Table();
        return $attributes === [] ? $tag : $tag->attributes($attributes);
    }

    /**
     * Generates a {@see Thead} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function thead(array $attributes = []): Thead
    {
        $tag = new Thead();
        return $attributes === [] ? $tag : $tag->attributes($attributes);
    }

    /**
     * Generates a {@see Tbody} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function tbody(array $attributes = []): Tbody
    {
        $tag = new Tbody();
        return $attributes === [] ? $tag : $tag->attributes($attributes);
    }

    /**
     * Generates a {@see Tfoot} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function tfoot(array $attributes = []): Tfoot
    {
        $tag = new Tfoot();
        return $attributes === [] ? $tag : $tag->attributes($attributes);
    }

    /**
     * Generates a {@see Tr} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function tr(array $attributes = []): Tr
    {
        $tag = new Tr();
        return $attributes === [] ? $tag : $tag->attributes($attributes);
    }

    /**
     * Generates a {@see Td} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function td(string|Stringable|int|float|null $content = '', array $attributes = []): Td
    {
        $tag = new Td();
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if ($attributes !== []) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Th} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function th(string|Stringable|int|float|null $content = '', array $attributes = []): Th
    {
        $tag = new Th();
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if ($attributes !== []) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Br} tag.
     */
    public static function br(): Br
    {
        return new Br();
    }

    /**
     * Generates a {@see Video} tag.
     */
    public static function video(): Video
    {
        return new Video();
    }

    /**
     * Generates a {@see Audio} tag.
     */
    public static function audio(): Audio
    {
        return new Audio();
    }

    /**
     * Generates a {@see Track} tag.
     */
    public static function track(?string $src = null): Track
    {
        $tag = new Track();
        return $src === null ? $tag : $tag->src($src);
    }

    /**
     * Generates a {@see Picture} tag.
     */
    public static function picture(): Picture
    {
        return new Picture();
    }

    /**
     * Generates a {@see Source} tag.
     */
    public static function source(): Source
    {
        return new Source();
    }

    /**
     * Generates a {@see Html} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param string|null $lang The document language.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function html(string|Stringable|int|float|null $content = '', ?string $lang = null, array $attributes = []): Tag\Html
    {
        $tag = new Tag\Html();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if ($lang !== null) {
            $tag = $tag->lang($lang);
        }
        return $tag;
    }

    /**
     * Generates a {@see Body} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function body(string|Stringable|int|float|null $content = '', array $attributes = []): Body
    {
        $tag = new Body();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Article} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function article(string|Stringable|int|float|null $content = '', array $attributes = []): Article
    {
        $tag = new Article();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Section} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function section(string|Stringable|int|float|null $content = '', array $attributes = []): Section
    {
        $tag = new Section();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Nav} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function nav(string|Stringable|int|float|null $content = '', array $attributes = []): Nav
    {
        $tag = new Nav();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Aside} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function aside(string|Stringable|int|float|null $content = '', array $attributes = []): Aside
    {
        $tag = new Aside();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Hgroup} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function hgroup(string|Stringable|int|float|null $content = '', array $attributes = []): Hgroup
    {
        $tag = new Hgroup();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Header} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function header(string|Stringable|int|float|null $content = '', array $attributes = []): Header
    {
        $tag = new Header();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Hr} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function hr(array $attributes = []): Hr
    {
        $tag = new Hr();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Footer} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function footer(string|Stringable|int|float|null $content = '', array $attributes = []): Footer
    {
        $tag = new Footer();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Address} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function address(string|Stringable|int|float|null $content = '', array $attributes = []): Address
    {
        $tag = new Address();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Abbr} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function abbr(string|Stringable|int|float|null $content = '', array $attributes = []): Abbr
    {
        $tag = new Abbr();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Area} tag.
     *
     * @param string|null $alt The alternate text for the area.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function area(?string $alt = null, array $attributes = []): Area
    {
        $tag = new Area();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        if ($alt !== null) {
            $tag = $tag->alt($alt);
        }
        return $tag;
    }

    /**
     * Generates a {@see Base} tag.
     *
     * @param string|null $url The base URL for the document.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function base(?string $url = null, array $attributes = []): Base
    {
        $tag = new Base();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        if ($url !== null) {
            $tag = $tag->href($url);
        }
        return $tag;
    }

    /**
     * Generates a {@see Bdi} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function bdi(string|Stringable|int|float|null $content = '', array $attributes = []): Bdi
    {
        $tag = new Bdi();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Bdo} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function bdo(string|Stringable|int|float|null $content = '', array $attributes = []): Bdo
    {
        $tag = new Bdo();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Blockquote} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function blockquote(string|Stringable|int|float|null $content = '', array $attributes = []): Blockquote
    {
        $tag = new Blockquote();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Canvas} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function canvas(string|Stringable|int|float|null $content = '', array $attributes = []): Canvas
    {
        $tag = new Canvas();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Cite} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function cite(string|Stringable|int|float|null $content = '', array $attributes = []): Cite
    {
        $tag = new Cite();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Data} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function data(string|Stringable|int|float|null $content = '', array $attributes = []): Data
    {
        $tag = new Data();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Dd} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function dd(string|Stringable|int|float|null $content = '', array $attributes = []): Dd
    {
        $tag = new Dd();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Del} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function del(string|Stringable|int|float|null $content = '', array $attributes = []): Del
    {
        $tag = new Del();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Details} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function details(string|Stringable|int|float|null $content = '', array $attributes = []): Details
    {
        $tag = new Details();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Dfn} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function dfn(string|Stringable|int|float|null $content = '', array $attributes = []): Dfn
    {
        $tag = new Dfn();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Dialog} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function dialog(string|Stringable|int|float|null $content = '', array $attributes = []): Dialog
    {
        $tag = new Dialog();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Dl} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function dl(string|Stringable|int|float|null $content = '', array $attributes = []): Dl
    {
        $tag = new Dl();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Dt} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function dt(string|Stringable|int|float|null $content = '', array $attributes = []): Dt
    {
        $tag = new Dt();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Embed} tag.
     *
     * @param string|null $src The URL of the embedded resource.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function embed(?string $src = null, array $attributes = []): Embed
    {
        $tag = new Embed();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        if ($src !== null) {
            $tag = $tag->src($src);
        }
        return $tag;
    }

    /**
     * Generates a {@see Figcaption} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function figcaption(string|Stringable|int|float|null $content = '', array $attributes = []): Figcaption
    {
        $tag = new Figcaption();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Figure} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function figure(string|Stringable|int|float|null $content = '', array $attributes = []): Figure
    {
        $tag = new Figure();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Head} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function head(string|Stringable|int|float|null $content = '', array $attributes = []): Head
    {
        $tag = new Head();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Iframe} tag.
     *
     * @param string|null $src The src attribute value.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function iframe(?string $src = null, array $attributes = []): Iframe
    {
        $tag = new Iframe();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        if ($src !== null) {
            $tag = $tag->src($src);
        }
        return $tag;
    }

    /**
     * Generates a {@see Ins} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function ins(string|Stringable|int|float|null $content = '', array $attributes = []): Ins
    {
        $tag = new Ins();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Kbd} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function kbd(string|Stringable|int|float|null $content = '', array $attributes = []): Kbd
    {
        $tag = new Kbd();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Main} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function main(string|Stringable|int|float|null $content = '', array $attributes = []): Main
    {
        $tag = new Main();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Map} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function map(string|Stringable|int|float|null $content = '', array $attributes = []): Map
    {
        $tag = new Map();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Mark} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function mark(string|Stringable|int|float|null $content = '', array $attributes = []): Mark
    {
        $tag = new Mark();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Menu} tag.
     *
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function menu(array $attributes = []): Menu
    {
        $tag = new Menu();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $tag;
    }

    /**
     * Generates a {@see Meter} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function meter(string|Stringable|int|float|null $content = '', array $attributes = []): Meter
    {
        $tag = new Meter();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see ObjectTag} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function object(string|Stringable|int|float|null $content = '', array $attributes = []): ObjectTag
    {
        $tag = new ObjectTag();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Output} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function output(string|Stringable|int|float|null $content = '', array $attributes = []): Output
    {
        $tag = new Output();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Progress} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function progress(string|Stringable|int|float|null $content = '', array $attributes = []): Progress
    {
        $tag = new Progress();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Q} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function q(string|Stringable|int|float|null $content = '', array $attributes = []): Q
    {
        $tag = new Q();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Rp} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function rp(string|Stringable|int|float|null $content = '', array $attributes = []): Rp
    {
        $tag = new Rp();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Rt} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function rt(string|Stringable|int|float|null $content = '', array $attributes = []): Rt
    {
        $tag = new Rt();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Ruby} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function ruby(string|Stringable|int|float|null $content = '', array $attributes = []): Ruby
    {
        $tag = new Ruby();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see S} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function s(string|Stringable|int|float|null $content = '', array $attributes = []): S
    {
        $tag = new S();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Samp} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function samp(string|Stringable|int|float|null $content = '', array $attributes = []): Samp
    {
        $tag = new Samp();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Search} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function search(string|Stringable|int|float|null $content = '', array $attributes = []): Search
    {
        $tag = new Search();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Slot} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function slot(string|Stringable|int|float|null $content = '', array $attributes = []): Slot
    {
        $tag = new Slot();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Sub} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function sub(string|Stringable|int|float|null $content = '', array $attributes = []): Sub
    {
        $tag = new Sub();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Summary} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function summary(string|Stringable|int|float|null $content = '', array $attributes = []): Summary
    {
        $tag = new Summary();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Sup} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function sup(string|Stringable|int|float|null $content = '', array $attributes = []): Sup
    {
        $tag = new Sup();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Template} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function template(string|Stringable|int|float|null $content = '', array $attributes = []): Template
    {
        $tag = new Template();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Time} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function time(string|Stringable|int|float|null $content = '', array $attributes = []): Time
    {
        $tag = new Time();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see U} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function u(string|Stringable|int|float|null $content = '', array $attributes = []): U
    {
        $tag = new U();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see VarTag} tag.
     *
     * @param string|Stringable|int|float|null $content Tag content.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     */
    public static function var(string|Stringable|int|float|null $content = '', array $attributes = []): VarTag
    {
        $tag = new VarTag();
        if (!empty($attributes)) {
            $tag = $tag->attributes($attributes);
        }
        return $content === '' ? $tag : $tag->content($content);
    }

    /**
     * Generates a {@see Wbr} tag.
     */
    public static function wbr(): Wbr
    {
        return new Wbr();
    }

    /**
     * Renders the HTML tag attributes.
     *
     * Attributes whose values are of boolean type will be treated as
     * [boolean attributes](https://www.w3.org/TR/html5/infrastructure.html#boolean-attributes).
     *
     * Attributes whose values are null will not be rendered. The values of attributes will be HTML-encoded using
     * {@see encodeAttribute()}.
     *
     * The "data" attribute is specially handled when it is receiving an array value. In this case, the array will be
     * "expanded" and a list data attributes will be rendered. For example, if `'data' => ['id' => 1, 'name' => 'yii']`
     * then this will be rendered `data-id="1" data-name="yii"`.
     *
     * Additionally, `'data' => ['params' => ['id' => 1, 'name' => 'yii'], 'status' => 'ok']` will be rendered as:
     * `data-params='{"id":1,"name":"yii"}' data-status="ok"`.
     *
     * @param array<string, mixed> $attributes Attributes to be rendered. The attribute values will be HTML-encoded using
     * {@see encodeAttribute()}.
     *
     * @throws JsonException
     *
     * @return string The rendering result. If the attributes are not empty, they will be rendered into a string
     * with a leading white space (so that it can be directly appended to the tag name in a tag). If there is no
     * attribute, an empty string will be returned.
     */
    public static function renderTagAttributes(array $attributes): string
    {
        $html = '';
        /**
         * @var string $name
         */
        foreach ($attributes as $name => $value) {
            if (is_bool($value)) {
                if ($value) {
                    $html .= self::renderAttribute($name);
                }
            } elseif (is_array($value)) {
                if (in_array($name, self::DATA_ATTRIBUTES, true)) {
                    /** @var (scalar[]|string|Stringable|null)[] $value */
                    foreach ($value as $n => $v) {
                        if (!isset($v)) {
                            continue;
                        }
                        $fullName = "$name-$n";
                        if (in_array($fullName, self::ATTRIBUTES_WITH_CONCATENATED_VALUES, true)) {
                            $html .= self::renderAttribute(
                                $fullName,
                                self::encodeAttribute(
                                    is_array($v) ? implode(' ', $v) : $v,
                                ),
                            );
                        } else {
                            $html .= is_array($v)
                                ? self::renderAttribute($fullName, Json::htmlEncode($v), '\'')
                                : self::renderAttribute($fullName, self::encodeAttribute($v));
                        }
                    }
                } elseif (in_array($name, self::ATTRIBUTES_WITH_CONCATENATED_VALUES, true)) {
                    /** @var string[] $value */
                    if (empty($value)) {
                        continue;
                    }
                    $html .= self::renderAttribute($name, self::encodeAttribute(implode(' ', $value)));
                } elseif ($name === 'style') {
                    /** @var array<string, string|null> $value */
                    $style = self::cssStyleFromArray($value);
                    if ($style === null) {
                        continue;
                    }
                    $html .= self::renderAttribute($name, self::encodeAttribute($style));
                } else {
                    $html .= self::renderAttribute($name, Json::htmlEncode($value), '\'');
                }
            } elseif ($value !== null) {
                $html .= self::renderAttribute($name, self::encodeAttribute($value));
            }
        }

        return $html;
    }

    /**
     * Adds a CSS class (or several classes) to the specified attributes.
     *
     * If the CSS class is already in the attributes, it will not be added again. If class specification at given
     * attributes is an array, and some class placed there with the named (string) key, overriding of such key will have
     * no effect. For example:
     *
     * ```php
     * $attributes = ['class' => ['persistent' => 'initial']];
     *
     * // ['class' => ['persistent' => 'initial']];
     * Html::addCssClass($attributes, ['persistent' => 'override']);
     * ```
     *
     * @see removeCssClass()
     *
     * @param array<string, mixed> $attributes The attributes to be modified. All string values in the array must be valid UTF-8
     * strings.
     * @param BackedEnum|string|(BackedEnum|bool|string|null)[]|null $class The CSS class(es) to be added. Null values will
     * be ignored. When passing an array, use a boolean value to conditionally include/exclude a class by its key.
     */
    public static function addCssClass(array &$attributes, BackedEnum|array|string|null $class): void
    {
        if ($class === null) {
            return;
        }

        if ($class instanceof BackedEnum) {
            if (is_int($class->value)) {
                return;
            }
            $class = $class->value;
        }

        if (is_array($class)) {
            $filteredClass = [];
            foreach ($class as $key => $value) {
                if (is_bool($value)) {
                    if ($value && is_string($key)) {
                        $filteredClass[] = $key;
                    }
                    continue;
                }

                if ($value instanceof BackedEnum) {
                    $value = is_string($value->value) ? $value->value : null;
                }

                if ($value !== null) {
                    if (is_int($key) && array_key_exists($key, $filteredClass)) {
                        $filteredClass[] = $value;
                    } else {
                        $filteredClass[$key] = $value;
                    }
                }
            }
            if (empty($filteredClass)) {
                return;
            }
            $class = $filteredClass;
        }

        if (isset($attributes['class'])) {
            if (is_array($attributes['class'])) {
                // @phpstan-ignore-next-line argument.type (The class attribute is expected to be a list of CSS classes at this point)
                $attributes['class'] = self::mergeCssClasses($attributes['class'], (array) $class);
            } else {
                /**
                 * @var list<string> $classes We assume that `$attributes['class']` is valid UTF-8 string, so `preg_split()`
                 * never returns `false`.
                 */
                // @phpstan-ignore-next-line argument.type (The class attribute is assumed to be a valid UTF-8 string)
                $classes = preg_split('/\s+/', $attributes['class'], -1, PREG_SPLIT_NO_EMPTY);
                $classes = self::mergeCssClasses($classes, (array) $class);
                $attributes['class'] = is_array($class) ? $classes : implode(' ', $classes);
            }
        } else {
            $attributes['class'] = $class;
        }
    }

    /**
     * Removes a CSS class from the specified attributes.
     *
     * @see addCssClass()
     *
     * @param array<string, mixed> $attributes The attributes to be modified.
     * @param string|string[] $class The CSS class(es) to be removed.
     */
    public static function removeCssClass(array &$attributes, string|array $class): void
    {
        if (isset($attributes['class'])) {
            if (is_array($attributes['class'])) {
                // @phpstan-ignore-next-line argument.type (The class attribute is expected to contain CSS classes at this point)
                $classes = array_diff($attributes['class'], (array) $class);
                if (empty($classes)) {
                    unset($attributes['class']);
                } else {
                    $attributes['class'] = $classes;
                }
            } else {
                /** @var list<string> */
                // @phpstan-ignore-next-line cast.string (The class attribute is assumed to be a valid UTF-8 string)
                $classes = preg_split('/\s+/', (string) $attributes['class'], -1, PREG_SPLIT_NO_EMPTY);
                $classes = array_diff($classes, (array) $class);
                if (empty($classes)) {
                    unset($attributes['class']);
                } else {
                    $attributes['class'] = implode(' ', $classes);
                }
            }
        }
    }

    /**
     * Adds the specified CSS styles to the HTML attributes.
     *
     * If the attributes already contain a `style` element, the new style will be merged
     * with the existing one. If a CSS property exists in both the new and the old styles,
     * the old one may be overwritten if `$overwrite` is true.
     *
     * For example,
     *
     * ```php
     * Html::addCssStyle($attributes, 'width: 100px; height: 200px');
     * ```
     *
     * @see removeCssStyle()
     *
     * @param array<string, mixed> $attributes The HTML attributes to be modified.
     * @param array<string, string|null>|string $style The new style string (e.g. `'width: 100px; height: 200px'`) or
     * array (e.g. `['width' => '100px', 'height' => '200px']`). Null values in the array will be ignored.
     * @param bool $overwrite Whether to overwrite existing CSS properties if the new style contains them too.
     */
    public static function addCssStyle(array &$attributes, array|string $style, bool $overwrite = true): void
    {
        if (!empty($attributes['style'])) {
            /** @var array<string, string|null> $oldStyle */
            // @phpstan-ignore-next-line argument.type (The style attribute is assumed to be a CSS string here)
            $oldStyle = is_array($attributes['style']) ? $attributes['style'] : self::cssStyleToArray($attributes['style']);
            $newStyle = is_array($style) ? $style : self::cssStyleToArray($style);
            $newStyle = array_filter($newStyle, static fn(?string $value): bool => $value !== null);
            if (!$overwrite) {
                foreach ($newStyle as $property => $_value) {
                    if (isset($oldStyle[$property])) {
                        unset($newStyle[$property]);
                    }
                }
            }
            $style = array_merge($oldStyle, $newStyle);
        }
        $attributes['style'] = is_array($style) ? self::cssStyleFromArray($style) : $style;
    }

    /**
     * Removes the specified CSS styles from the HTML attributes.
     *
     * For example,
     *
     * ```php
     * Html::removeCssStyle($attributes, ['width', 'height']);
     * ```
     *
     * @see addCssStyle()
     *
     * @param array<string, mixed> $attributes The HTML attributes to be modified.
     * @param string|string[] $properties The CSS properties to be removed. You may use a string if you are removing a
     * single property.
     */
    public static function removeCssStyle(array &$attributes, string|array $properties): void
    {
        if (!empty($attributes['style'])) {
            /** @var array<string, string|null> $style */
            // @phpstan-ignore-next-line argument.type (The style attribute is assumed to be a CSS string here)
            $style = is_array($attributes['style']) ? $attributes['style'] : self::cssStyleToArray($attributes['style']);
            foreach ((array) $properties as $property) {
                unset($style[$property]);
            }
            $attributes['style'] = self::cssStyleFromArray($style);
        }
    }

    /**
     * Converts a CSS style array into a string representation.
     *
     * For example,
     *
     * ```php
     * // width: 100px; height: 200px;
     * Html::cssStyleFromArray(['width' => '100px', 'height' => '200px']);
     * ```
     *
     * @see cssStyleToArray()
     *
     * @param array<string, string|null> $style The CSS style array. The array keys are the CSS property names,
     * and the array values are the corresponding CSS property values. Null values will be skipped.
     *
     * @return string|null The CSS style string. If the CSS style is empty, a null will be returned.
     */
    public static function cssStyleFromArray(array $style): ?string
    {
        $result = '';
        foreach ($style as $name => $value) {
            if ($value !== null) {
                $result .= "$name: $value; ";
            }
        }

        // Return null if empty to avoid rendering the "style" attribute.
        return $result === '' ? null : rtrim($result);
    }

    /**
     * Converts a CSS style string into an array representation.
     *
     * The array keys are the CSS property names, and the array values are the corresponding CSS property values.
     *
     * For example,
     *
     * ```php
     * // ['width' => '100px', 'height' => '200px']
     * Html::cssStyleToArray('width: 100px; height: 200px;');
     * ```
     *
     * @see cssStyleFromArray()
     *
     * @param string|Stringable $style The CSS style string.
     *
     * @return array<string, string> The array representation of the CSS style.
     */
    public static function cssStyleToArray(string|Stringable $style): array
    {
        $result = [];
        foreach (explode(';', (string) $style) as $property) {
            $property = explode(':', $property);
            if (count($property) > 1) {
                $result[trim($property[0])] = trim($property[1]);
            }
        }

        return $result;
    }

    /**
     * Normalize PCRE regular expression to use in the "pattern" HTML attribute:
     *  - convert \x{FFFF} to \uFFFF;
     *  - remove flags and delimiters.
     *
     * For example:
     *
     * ```php
     * Html::normalizeRegexpPattern('/([a-z0-9-]+)/im'); // will return: ([a-z0-9-]+)
     * ```
     *
     * @link https://html.spec.whatwg.org/multipage/input.html#the-pattern-attribute
     *
     * @param string $regexp PCRE regular expression. It must be valid UTF-8 string.
     * @param string|null $delimiter Regular expression delimiter.
     *
     * @throws InvalidArgumentException if incorrect regular expression or delimiter
     *
     * @return string Value for use in the "pattern" HTML attribute
     */
    public static function normalizeRegexpPattern(string $regexp, ?string $delimiter = null): string
    {
        if (strlen($regexp) < 2) {
            throw new InvalidArgumentException('Incorrect regular expression.');
        }

        /**
         * @var string $pattern We assume that `$regexp` is valid UTF-8 string, so `preg_replace()` never returns
         * `null`.
         */
        $pattern = preg_replace('/\\\\x{?([0-9a-fA-F]+)}?/', '\u$1', $regexp);

        if ($delimiter === null) {
            $delimiter = substr($pattern, 0, 1);
        } elseif (strlen($delimiter) !== 1) {
            throw new InvalidArgumentException('Incorrect delimiter.');
        }

        $endPosition = strrpos($pattern, $delimiter, 1);
        if ($endPosition === false) {
            throw new InvalidArgumentException('Incorrect regular expression.');
        }

        return substr($pattern, 1, $endPosition - 1);
    }

    public static function getArrayableName(string $name): string
    {
        return !str_ends_with($name, '[]') ? $name . '[]' : $name;
    }

    public static function getNonArrayableName(string $name): string
    {
        return str_ends_with($name, '[]') ? substr($name, 0, -2) : $name;
    }

    /**
     * Merges already existing CSS classes with new one.
     *
     * This method provides the priority for named existing classes over additional.
     *
     * @param string[] $existingClasses Already existing CSS classes.
     * @param string[] $additionalClasses CSS classes to be added.
     *
     * @return string[] The merge result.
     */
    private static function mergeCssClasses(array $existingClasses, array $additionalClasses): array
    {
        foreach ($additionalClasses as $key => $class) {
            if (is_int($key) && !in_array($class, $existingClasses, true)) {
                $existingClasses[] = $class;
            } elseif (!isset($existingClasses[$key])) {
                $existingClasses[$key] = $class;
            }
        }

        return array_unique($existingClasses);
    }

    /**
     * Render attribute in HTML tag.
     *
     * @link https://html.spec.whatwg.org/#a-quick-introduction-to-html
     * @link https://html.spec.whatwg.org/multipage/syntax.html#attributes-2
     *
     * @throws InvalidArgumentException When attribute name is empty or contains forbidden symbols:
     *   - range U+0000 NULL to U+001F INFORMATION SEPARATOR ONE
     *   - range U+007F DELETE to U+009F APPLICATION PROGRAM COMMAND
     *   - U+0020 SPACE
     *   - U+0022 (")
     *   - U+0027 (')
     *   - U+003E (>)
     *   - U+002F (/)
     *   - U+003D (=)
     *   - range U+FDD0 to U+FDEF
     *   - U+FFFE, U+FFFF, U+1FFFE, U+1FFFF, U+2FFFE, U+2FFFF, U+3FFFE, U+3FFFF, U+4FFFE, U+4FFFF, U+5FFFE, U+5FFFF,
     *     U+6FFFE, U+6FFFF, U+7FFFE, U+7FFFF, U+8FFFE, U+8FFFF, U+9FFFE, U+9FFFF, U+AFFFE, U+AFFFF, U+BFFFE,
     *     U+BFFFF, U+CFFFE, U+CFFFF, U+DFFFE, U+DFFFF, U+EFFFE, U+EFFFF, U+FFFFE, U+FFFFF, U+10FFFE, or U+10FFFF
     */
    private static function renderAttribute(string $name, string $encodedValue = '', string $quote = '"'): string
    {
        if ($name === '') {
            throw new InvalidArgumentException('Attribute name is empty.');
        }

        if (
            preg_match(
                '~[\x{0000}-\x{001F}\x{007F}-\x{009F}\x{FDD0}-\x{FDEF}\x{FFFE}\x{FFFF}\x{1FFFE}\x{1FFFF}\x{2FFFE}\x{2FFFF}\x{3FFFE}\x{3FFFF}\x{4FFFE}\x{4FFFF}\x{5FFFE}\x{5FFFF}\x{6FFFE}\x{6FFFF}\x{7FFFE}\x{7FFFF}\x{8FFFE}\x{8FFFF}\x{9FFFE}\x{9FFFF}\x{AFFFE}\x{AFFFF}\x{BFFFE}\x{BFFFF}\x{CFFFE}\x{CFFFF}\x{DFFFE}\x{DFFFF}\x{EFFFE}\x{EFFFF}\x{FFFFE}\x{FFFFF}\x{10FFFE}\x{10FFFF} "\'>/=]~u',
                $name,
            ) > 0
        ) {
            throw new InvalidArgumentException('Attribute name "' . $name . '" contains invalid character(s).');
        }

        // The value, along with the "=" character, can be omitted altogether if the value is the empty string.
        if ($encodedValue === '') {
            return ' ' . $name;
        }

        return ' ' . $name . '=' . $quote . $encodedValue . $quote;
    }
}
