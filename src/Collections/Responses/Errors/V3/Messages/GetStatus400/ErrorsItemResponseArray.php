<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\Errors\V3\Messages\GetStatus400;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\Errors\V3\Messages\GetStatus400\ErrorsItemResponse> */
final class ErrorsItemResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\Errors\V3\Messages\GetStatus400\ErrorsItemResponse::class;
}
