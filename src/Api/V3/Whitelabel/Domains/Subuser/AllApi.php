<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Domains\Subuser;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\V3\Whitelabel\Domains\Subuser\All\Get\Response200;
use \SendGridSDK\Query\V3\Whitelabel\Domains\Subuser\All\Get;

final class AllApi extends SendGridSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/domains/subuser/all',
            query: $query,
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
