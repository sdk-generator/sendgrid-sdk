<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Links;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\LinkBranding200;
use \SendGridSDK\Headers\V3\Whitelabel\Links\DefaultModel\Get as DefaultModelGet;
use \SendGridSDK\Query\V3\Whitelabel\Links\DefaultModel\Get;

final class DefaultModelApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        DefaultModelGet $headers = new DefaultModelGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LinkBranding200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/links/default',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => LinkBranding200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
