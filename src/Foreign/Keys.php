<?php
declare(strict_types=1);

namespace Foreign\Keys;

/**
 * @return list<string>
 */
function unsafeKeys(mixed $value): array
{
    if (\is_array($value)) {
        return \array_map('strval', \array_keys($value));
    }
    if (\is_object($value)) {
        return \array_map('strval', \array_keys(\get_object_vars($value)));
    }
    return [];
}
