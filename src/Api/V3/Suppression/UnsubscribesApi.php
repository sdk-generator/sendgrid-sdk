<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Suppression;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\V3\Suppression\Unsubscribes\Get\Response200;
use \SendGridSDK\Headers\V3\Suppression\Unsubscribes\Get as UnsubscribesGet;
use \SendGridSDK\Query\V3\Suppression\Unsubscribes\Get;

final class UnsubscribesApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        UnsubscribesGet $headers = new UnsubscribesGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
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
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
