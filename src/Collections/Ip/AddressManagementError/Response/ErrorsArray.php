<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Ip\AddressManagementError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Ip\AddressManagementError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Ip\AddressManagementError\Response\ErrorsDTO::class;
}
