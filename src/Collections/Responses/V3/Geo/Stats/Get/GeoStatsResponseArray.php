<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\V3\Geo\Stats\Get;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\V3\Geo\Stats\Get\GeoStatsResponse> */
final class GeoStatsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\V3\Geo\Stats\Get\GeoStatsResponse::class;
}
