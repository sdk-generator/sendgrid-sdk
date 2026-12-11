<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\Errors\Status500;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\Errors\Status500\ErrorsItemResponse> */
final class ErrorsItemResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\Errors\Status500\ErrorsItemResponse::class;
}
