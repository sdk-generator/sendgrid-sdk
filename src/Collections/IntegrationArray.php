<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Integration> */
final class IntegrationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Integration::class;
}
