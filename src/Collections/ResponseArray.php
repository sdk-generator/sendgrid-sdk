<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Invalid\Email> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Invalid\Email::class;
    protected array $array_rules = [
        'minItems' => 0,
        'maxItems' => 1,
    ];
}
