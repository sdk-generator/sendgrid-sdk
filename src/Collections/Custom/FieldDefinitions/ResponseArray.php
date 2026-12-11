<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Custom\FieldDefinitions;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Custom\FieldDefinitions\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Custom\FieldDefinitions\Response::class;
}
