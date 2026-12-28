<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\VerifiedSenders;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\VerifiedSendersErrorResponse;
use \SendGridSDK\DTOs\V3\VerifiedSenders\Verify\ByToken\Get\{Response404, Response500};

final class VerifyApi extends SendGridSDK
{
    public static function getByToken(
        string $token,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::GET,
            uri: '/v3/verified_senders/verify/{token}',
            path: new UriParams(['token' => $token]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        );
    }
}
