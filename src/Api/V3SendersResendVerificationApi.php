<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Senders\BySenderId\ResendVerification\Post\{Response400, Response404};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3SendersResendVerificationApi extends SendGridSDK
{
    public static function postBySenderId(
        int $sender_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/senders/{sender_id}/resend_verification',
            path: new UriParams(['sender_id' => $sender_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => Response400::class, 404 => Response404::class],
            connector: self::connection($connector, $server),
        );
    }
}
