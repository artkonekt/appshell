<?php

declare(strict_types=1);

/**
 * Contains the DataPath class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Widgets\Support;

/**
 * A pre-parsed, dot-separated attribute path, like `tenant.customer.name` or `type.label()`
 * Parsed paths are kept in memory, since widgets resolve the same paths for every row.
 */
final class DataPath
{
    private const MAX_CACHED = 2048;

    private static array $cache = [];

    /**
     * @param array<int, array{0: string, 1: ?string}> $segments [attribute, method name if it's a method call]
     */
    private function __construct(
        private readonly array $segments,
    ) {
    }

    public static function of(string $path): self
    {
        if (isset(self::$cache[$path])) {
            return self::$cache[$path];
        }

        $segments = [];
        foreach (explode('.', $path) as $attribute) {
            $segments[] = [$attribute, str_ends_with($attribute, '()') ? str_replace('()', '', $attribute) : null];
        }

        $result = new self($segments);
        if (count(self::$cache) < self::MAX_CACHED) {
            self::$cache[$path] = $result;
        }

        return $result;
    }

    public function walk($model)
    {
        $result = $model;

        foreach ($this->segments as [$attribute, $method]) {
            $result = match (true) {
                is_array($result) => $result[$attribute],
                is_object($result) => null !== $method ? $result->{$method}() : $result->{$attribute},
                is_null($result) => null,
                is_string($result) => $result,
            };
        }

        return $result ?? '';
    }
}
