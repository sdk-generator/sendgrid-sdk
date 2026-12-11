<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\ListDeleteConflict;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ListDeleteConflict\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ListDeleteConflict\ErrorsDTO::class;
}
