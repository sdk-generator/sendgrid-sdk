<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\Errors\Status403;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\Errors\Status403\ErrorsItemResponse> */
final class ErrorsItemResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\Errors\Status403\ErrorsItemResponse::class;
}
