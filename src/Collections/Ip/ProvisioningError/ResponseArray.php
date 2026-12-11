<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Ip\ProvisioningError;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Ip\ProvisioningError\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Ip\ProvisioningError\Response::class;
}
