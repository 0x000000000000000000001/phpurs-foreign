<?php
declare(strict_types=1);

namespace Foreign\Index;

function undefinedSentinel(): \stdClass
{
    if (\function_exists('\\Foreign\\Ffi\\undefinedSentinel')) {
        return \Foreign\Ffi\undefinedSentinel();
    }
    if (\function_exists('\\Foreign\\undefinedSentinel')) {
        return \Foreign\undefinedSentinel();
    }
    static $fallback = null;
    return $fallback ??= new \stdClass();
}

function unsafeReadPropImpl(mixed $f, callable $s, mixed $key, mixed $value): mixed
{
    $undef = undefinedSentinel();
    if ($value === null || $value === $undef) {
        return $f;
    }
    if (\is_array($value)) {
        if ((\is_int($key) || \is_string($key)) && \array_key_exists($key, $value)) {
            return $s($value[$key]);
        }
        return $s($undef);
    }
    if (\is_object($value)) {
        $prop = (string) $key;
        if (\property_exists($value, $prop)) {
            return $s($value->$prop);
        }
        return $s($undef);
    }
    return $s($undef);
}

function unsafeHasOwnProperty(mixed $prop, mixed $value): bool
{
    if (\is_array($value)) {
        return (\is_int($prop) || \is_string($prop)) && \array_key_exists($prop, $value);
    }
    if (\is_object($value)) {
        return \property_exists($value, (string) $prop);
    }
    return false;
}

function unsafeHasProperty(mixed $prop, mixed $value): bool
{
    if (\is_array($value)) {
        return (\is_int($prop) || \is_string($prop)) && \array_key_exists($prop, $value);
    }
    if (\is_object($value)) {
        return \property_exists($value, (string) $prop);
    }
    return false;
}
