<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<string> */
final class StringMaxLength254MinLength3Array extends \TypedArray\TypedArray
{
    protected string $expected_type = 'string';
    protected array $item_rules = [
        'maxLength' => 254,
        'minLength' => 3,
    ];
}
