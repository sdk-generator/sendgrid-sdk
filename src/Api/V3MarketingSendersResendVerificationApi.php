<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\McSendersErrorResponse;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3MarketingSendersResendVerificationApi extends SendGridSDK
{
    public static function postById(
        int $id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
