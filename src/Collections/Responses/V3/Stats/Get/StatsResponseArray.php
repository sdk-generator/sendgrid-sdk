<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\V3\Stats\Get;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\V3\Stats\Get\StatsResponse> */
final class StatsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\V3\Stats\Get\StatsResponse::class;
}
