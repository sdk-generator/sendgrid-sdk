<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\WebhooksErrorResponse;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\WebhooksErrorResponse\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\WebhooksErrorResponse\ErrorsDTO::class;
}
