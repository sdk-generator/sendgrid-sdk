<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\ScopesErrorResponse;
use \SendGridSDK\DTOs\V3\Scopes\Get\{Response200, Response401};
use \SendGridSDK\Headers\V3\Scopes\Get;

final class ScopesApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/scopes',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => Response401::class, 403 => ScopesErrorResponse::class, 404 => ScopesErrorResponse::class, 500 => ScopesErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
