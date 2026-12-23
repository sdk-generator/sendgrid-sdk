<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Teammates\Pending\ByToken\Delete\Response404;
use \SendGridSDK\DTOs\V3\Teammates\Pending\Get\Response200;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3TeammatesPendingApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/teammates/pending',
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

    public static function deleteByToken(
        string $token,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/teammates/pending/{token}',
            path: new UriParams(['token' => $token]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => Response404::class],
            connector: self::connection($connector, $server),
        );
    }
}
