<?php

if (!isset($GLOBALS['__Purs_Undefined'])) {
    $GLOBALS['__Purs_Undefined'] = new \stdClass();
}

$exports['typeOf'] = function ($value) {
    if ($value === null) {
        return 'object';
    }
    if (is_array($value)) {
        return 'object';
    }
    if (is_bool($value)) {
        return 'boolean';
    }
    if (is_int($value) || is_float($value)) {
        return 'number';
    }
    if (is_string($value)) {
        return 'string';
    }
    if ($value === $GLOBALS['__Purs_Undefined']) {
        return 'undefined';
    }
    if (is_object($value)) {
        if ($value instanceof \Closure) {
            return 'function';
        }
        return 'object';
    }
    if ($value === $GLOBALS['__Purs_Undefined']) {
        return 'undefined';
    }
    return 'undefined';
};

$exports['tagOf'] = function ($value) {
    if ($value === $GLOBALS['__Purs_Undefined']) {
        return 'Undefined';
    }
    if ($value === null) {
        return 'Null';
    }
    if (is_array($value)) {
        return array_is_list($value) ? 'Array' : 'Object';
    }
    if (is_bool($value)) {
        return 'Boolean';
    }
    if (is_int($value) || is_float($value)) {
        return 'Number';
    }
    if (is_string($value)) {
        return 'String';
    }
    if (is_object($value)) {
        if ($value instanceof \Closure) {
            return 'Function';
        }
        if (get_class($value) === 'Data\JSDate\PursJSDate') {
            return 'Date';
        }
        return 'Object';
    }
    return 'Undefined';
};

$exports['isNull'] = function ($value) {
    return $value === null;
};

$exports['isUndefined'] = function ($value) {
    return $value === $GLOBALS['__Purs_Undefined'];
};

$exports['isArray'] = function ($value) {
    return is_array($value) && array_is_list($value);
};

return $exports;
