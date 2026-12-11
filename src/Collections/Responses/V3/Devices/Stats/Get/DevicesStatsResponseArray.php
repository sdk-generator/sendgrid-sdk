<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\V3\Devices\Stats\Get;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\V3\Devices\Stats\Get\DevicesStatsResponse> */
final class DevicesStatsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\V3\Devices\Stats\Get\DevicesStatsResponse::class;
}
