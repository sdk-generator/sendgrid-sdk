<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Domains;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\V3\Whitelabel\Domains\DefaultModel\Get\Response200;
use \SendGridSDK\Headers\V3\Whitelabel\Domains\DefaultModel\Get as DefaultModelGet;
use \SendGridSDK\Query\V3\Whitelabel\Domains\DefaultModel\Get;

final class DefaultModelApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        DefaultModelGet $headers = new DefaultModelGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/domains/default',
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
