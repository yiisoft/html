<?php

declare(strict_types=1);

namespace Yiisoft\Html\Tag;

use Stringable;
use Yiisoft\Html\Tag\Base\NormalTag;
use Yiisoft\Html\Tag\Base\TableCellTag;

/**
 * @link https://www.w3.org/TR/html52/tabular-data.html#the-tr-element
 */
final class Tr extends NormalTag
{
    /**
     * @var TableCellTag[]
     */
    private array $items = [];

    /**
     * @param TableCellTag ...$cells One or more cells.
     */
    public function cells(TableCellTag ...$cells): self
    {
        $new = clone $this;
        $new->items = $cells;
        return $new;
    }

    /**
     * @param TableCellTag ...$cells One or more cells.
     */
    public function addCells(TableCellTag ...$cells): self
    {
        $new = clone $this;
        $new->items = array_merge($new->items, $cells);
        return $new;
    }

    /**
     * @param string[] $strings Array of data cells ({@see Td}) as strings.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     * @param bool $encode Whether to encode strings passed.
     */
    public function dataStrings(array $strings, array $attributes = [], bool $encode = true): self
    {
        return $this->cells(...$this->makeDataCells($strings, $attributes, $encode));
    }

    /**
     * @param string[] $strings Array of data cells ({@see Td}) as strings.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     * @param bool $encode Whether to encode strings passed.
     */
    public function addDataStrings(array $strings, array $attributes = [], bool $encode = true): self
    {
        return $this->addCells(...$this->makeDataCells($strings, $attributes, $encode));
    }

    /**
     * @param (string|Stringable|int|float|null)[] $strings Array of header cells ({@see Th}) contents.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     * @param bool $encode Whether to encode strings passed.
     */
    public function headerStrings(array $strings, array $attributes = [], bool $encode = true): self
    {
        return $this->cells(...$this->makeHeaderCells($strings, $attributes, $encode));
    }

    /**
     * @param (string|Stringable|int|float|null)[] $strings Array of header cells ({@see Th}) contents.
     * @param array<string, mixed> $attributes The tag attributes in terms of name-value pairs.
     * @param bool $encode Whether to encode strings passed.
     */
    public function addHeaderStrings(array $strings, array $attributes = [], bool $encode = true): self
    {
        return $this->addCells(...$this->makeHeaderCells($strings, $attributes, $encode));
    }

    protected function generateContent(): string
    {
        return $this->items
            ? "\n" . implode("\n", $this->items) . "\n"
            : '';
    }

    protected function getName(): string
    {
        return 'tr';
    }

    /**
     * @param (string|Stringable|int|float|null)[] $strings
     * @param array<string, mixed> $attributes
     *
     * @return Td[]
     */
    private function makeDataCells(array $strings, array $attributes, bool $encode): array
    {
        return array_map(
            static fn(string|Stringable|int|float|null $string): Td => (new Td())
                ->content($string)
                ->attributes($attributes)
                ->encode($encode),
            $strings,
        );
    }

    /**
     * @param (string|Stringable|int|float|null)[] $strings
     * @param array<string, mixed> $attributes
     *
     * @return Th[]
     */
    private function makeHeaderCells(array $strings, array $attributes, bool $encode): array
    {
        return array_map(
            static fn(string|Stringable|int|float|null $string): Th => (new Th())
                ->content($string)
                ->attributes($attributes)
                ->encode($encode),
            $strings,
        );
    }
}
