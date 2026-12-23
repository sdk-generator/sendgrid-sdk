<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ResendVerifiedSenderResponse400, ResendVerifiedSenderResponse404, ResendVerifiedSenderResponse500,
    VerifiedSendersErrorResponse
};

final class V3VerifiedSendersResendApi extends SendGridSDK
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
            responses: [204 => null, 400 => ResendVerifiedSenderResponse400::class, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => ResendVerifiedSenderResponse404::class, 500 => ResendVerifiedSenderResponse500::class],
            connector: self::connection($connector, $server),
        );
    }
}
