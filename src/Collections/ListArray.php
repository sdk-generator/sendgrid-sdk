<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ListDTO> */
final class ListArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ListDTO::class;
}
