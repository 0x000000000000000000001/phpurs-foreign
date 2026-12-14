<?php
declare(strict_types=1);

namespace Foreign;

function undefinedSentinel(): \stdClass
{
    static $sentinel = null;
    return $sentinel ??= new \stdClass();
}

function typeOf(mixed $value): string
{
    if ($value === null || \is_array($value)) {
        return 'object';
    }
    if (\is_bool($value)) {
        return 'boolean';
    }
    if (\is_int($value) || \is_float($value)) {
        return 'number';
    }
    if (\is_string($value)) {
        return 'string';
    }
    if ($value === undefinedSentinel()) {
        return 'undefined';
    }
    if (\is_object($value)) {
        return $value instanceof \Closure ? 'function' : 'object';
    }
    return 'undefined';
}

function tagOf(mixed $value): string
{
    if ($value === undefinedSentinel()) {
        return 'Undefined';
    }
    if ($value === null) {
        return 'Null';
    }
    if (\is_array($value)) {
        return \array_is_list($value) ? 'Array' : 'Object';
    }
    if (\is_bool($value)) {
        return 'Boolean';
    }
    if (\is_int($value) || \is_float($value)) {
        return 'Number';
    }
    if (\is_string($value)) {
        return 'String';
    }
    if (\is_object($value)) {
        if ($value instanceof \Closure) {
            return 'Function';
        }
        $cls = \get_class($value);
        if ($cls === 'Data\\JSDate\\Ffi\\PursJSDate' || $cls === 'Data\\JSDate\\PursJSDate') {
            return 'Date';
        }
        return 'Object';
    }
    return 'Undefined';
}

function isNull(mixed $value): bool
{
    return $value === null;
}

function isUndefined(mixed $value): bool
{
    return $value === undefinedSentinel();
}

function isArray(mixed $value): bool
{
    return \is_array($value) && \array_is_list($value);
}
