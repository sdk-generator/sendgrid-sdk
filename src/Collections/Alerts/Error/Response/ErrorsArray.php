<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Alerts\Error\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Alerts\Error\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Alerts\Error\Response\ErrorsDTO::class;
}
