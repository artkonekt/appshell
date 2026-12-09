<?php

declare(strict_types=1);

/**
 * Contains the SubstitutionTemplate class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Widgets\Support;

/**
 * A pre-parsed widget definition string, like `$model`, `$model.type.label()` or `$model.amount $model.currency`.
 * Widgets resolve the same definitions for every row of a table, so the parsing is done only once per string.
 */
final class SubstitutionTemplate
{
    private const PATTERN = '/\$model\.([a-zA-Z0-9()_\.]+)/';

    private const MAX_CACHED = 2048;

    private const LITERAL = 0;
    private const MODEL = 1;
    private const SINGLE_PATH = 2;
    private const INTERPOLATED = 3;

    private static array $cache = [];

    /**
     * @param array<int, string|DataPath> $parts Literal strings and data paths of an interpolated template
     */
    private function __construct(
        private readonly int $kind,
        private readonly string $literal = '',
        private readonly ?DataPath $path = null,
        private readonly array $parts = [],
    ) {
    }

    public static function of(string $template): self
    {
        if (isset(self::$cache[$template])) {
            return self::$cache[$template];
        }

        $result = self::compile($template);
        if (count(self::$cache) < self::MAX_CACHED) {
            self::$cache[$template] = $result;
        }

        return $result;
    }

    public function resolve($model)
    {
        switch ($this->kind) {
            case self::MODEL:
                return $model;
            case self::SINGLE_PATH:
                return $this->path->walk($model);
            case self::INTERPOLATED:
                $result = '';
                foreach ($this->parts as $part) {
                    $result .= $part instanceof DataPath ? $part->walk($model) : $part;
                }

                return $result;
        }

        return $this->literal;
    }

    private static function compile(string $template): self
    {
        if ('$model' === $template) {
            return new self(self::MODEL);
        }

        // There's exactly one model and nothing else in the template.
        // This way the data type of the given field/method remains
        // intact, as opposed to the interpolation's string result
        if (preg_match('/^\$model\.[a-zA-Z0-9()_\.]+$/', $template)) {
            return new self(self::SINGLE_PATH, path: DataPath::of(substr($template, 7)));
        }

        if (!str_contains($template, '$model.')) {
            return new self(self::LITERAL, $template);
        }

        $pieces = preg_split(self::PATTERN, $template, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (count($pieces) < 2) {
            return new self(self::LITERAL, $template);
        }

        $parts = [];
        foreach ($pieces as $index => $piece) {
            if (1 === $index % 2) {
                $parts[] = DataPath::of($piece);
            } elseif ('' !== $piece) {
                $parts[] = $piece;
            }
        }

        return new self(self::INTERPOLATED, parts: $parts);
    }
}
