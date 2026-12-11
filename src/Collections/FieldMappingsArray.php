<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<string|null> */
final class FieldMappingsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = 'string' . '|null';
}
