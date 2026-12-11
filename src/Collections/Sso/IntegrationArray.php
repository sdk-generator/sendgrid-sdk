<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Sso;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Sso\Integration> */
final class IntegrationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Sso\Integration::class;
}
