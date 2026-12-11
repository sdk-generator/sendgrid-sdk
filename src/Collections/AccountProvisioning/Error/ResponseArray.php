<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\AccountProvisioning\Error;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\AccountProvisioning\Error\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\AccountProvisioning\Error\Response::class;
}
