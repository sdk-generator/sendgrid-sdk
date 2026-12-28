<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Senders\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\McSendersErrorResponse;
use \SendGridSDK\Headers\V3\Marketing\Senders\ById\ResendVerification\Post;

final class ResendVerificationApi extends SendGridSDK
{
    public static function postById(
        int $id,
        Post $headers = new Post(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/marketing/senders/{id}/resend_verification',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => McSendersErrorResponse::class, 404 => McSendersErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }
}
