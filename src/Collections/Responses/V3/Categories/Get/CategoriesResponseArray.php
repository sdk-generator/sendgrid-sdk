<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\V3\Categories\Get;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\V3\Categories\Get\CategoriesResponse> */
final class CategoriesResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\V3\Categories\Get\CategoriesResponse::class;
}
