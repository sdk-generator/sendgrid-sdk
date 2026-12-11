<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Api\KeysError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Api\KeysError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Api\KeysError\Response\ErrorsDTO::class;
}
