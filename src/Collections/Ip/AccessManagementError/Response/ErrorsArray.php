<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Ip\AccessManagementError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Ip\AccessManagementError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Ip\AccessManagementError\Response\ErrorsDTO::class;
}
