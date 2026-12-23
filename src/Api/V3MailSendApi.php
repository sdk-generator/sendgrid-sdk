<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\MailErrorResponse;
use \SendGridSDK\DTOs\V3\Mail\Send\Post;
use \SendGridSDK\Headers\ContentEncodingHeaders;

final class V3MailSendApi extends SendGridSDK
{
    public static function post(
        Post|null $body = null,
        ContentEncodingHeaders $headers = new ContentEncodingHeaders(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/mail/send',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => null, 400 => MailErrorResponse::class, 401 => MailErrorResponse::class, 403 => MailErrorResponse::class, 404 => MailErrorResponse::class, 405 => MailErrorResponse::class, 413 => MailErrorResponse::class, 500 => MailErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }
}
