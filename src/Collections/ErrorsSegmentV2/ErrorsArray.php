<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\ErrorsSegmentV2;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ErrorsSegmentV2\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ErrorsSegmentV2\ErrorsDTO::class;
}
