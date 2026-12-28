<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\VerifiedSenders;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\VerifiedSendersErrorResponse;
use \SendGridSDK\DTOs\V3\VerifiedSenders\Resend\ById\Post\{Response400, Response404, Response500};

final class ResendApi extends SendGridSDK
{
    public static function postById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/verified_senders/resend/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => Response400::class, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        );
    }
}
