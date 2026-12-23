<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListGlobalSuppressionResponse200;
use \SendGridSDK\Headers\OnBehalfOfHeaders650a29cd;
use \SendGridSDK\Query\ListGlobalSuppressionQuery;

final class V3SuppressionUnsubscribesApi extends SendGridSDK
{
    public static function get(
        ?ListGlobalSuppressionQuery $query = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListGlobalSuppressionResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/unsubscribes',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListGlobalSuppressionResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
