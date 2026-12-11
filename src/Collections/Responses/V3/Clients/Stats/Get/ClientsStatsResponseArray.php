<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\V3\Clients\Stats\Get;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\V3\Clients\Stats\Get\ClientsStatsResponse> */
final class ClientsStatsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\V3\Clients\Stats\Get\ClientsStatsResponse::class;
}
