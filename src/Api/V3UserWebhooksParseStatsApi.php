<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListParseStaticResponse200;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListParseStaticQuery;

final class V3UserWebhooksParseStatsApi extends SendGridSDK
{
    public static function get(
        ListParseStaticQuery $query,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListParseStaticResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/parse/stats',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListParseStaticResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
