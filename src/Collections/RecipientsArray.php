<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\stdClass> */
final class RecipientsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \stdClass::class;
}
