<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListDeviceStatResponse200;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\AggregatedByEndDateStartDateQuery8428ed7d;

final class V3DevicesStatsApi extends SendGridSDK
{
    public static function get(
        AggregatedByEndDateStartDateQuery8428ed7d $query,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListDeviceStatResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/devices/stats',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListDeviceStatResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
