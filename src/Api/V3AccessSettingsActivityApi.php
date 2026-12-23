<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{IpAccessManagementErrorResponse, ListAccessActivityResponse200, ListAccessActivityResponse500};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListAccessActivityQuery;

final class V3AccessSettingsActivityApi extends SendGridSDK
{
    public static function get(
        ?ListAccessActivityQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAccessActivityResponse200 {
        /** @var ListAccessActivityResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/access_settings/activity',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAccessActivityResponse200::class, 401 => IpAccessManagementErrorResponse::class, 403 => IpAccessManagementErrorResponse::class, 404 => IpAccessManagementErrorResponse::class, 500 => ListAccessActivityResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
