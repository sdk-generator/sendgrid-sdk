<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\{GetClientStatResponse200, ListClientStatResponse200};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Path\ClientTypePath;
use \SendGridSDK\Query\AggregatedByEndDateStartDateQueryf6ba119d;

final class V3ClientsStatsApi extends SendGridSDK
{
    public static function get(
        AggregatedByEndDateStartDateQueryf6ba119d $query,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListClientStatResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/clients/stats',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListClientStatResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByClientType(
        ClientTypePath $path,
        AggregatedByEndDateStartDateQueryf6ba119d $query,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetClientStatResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/clients/{client_type}/stats',
            path: $path,
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetClientStatResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
