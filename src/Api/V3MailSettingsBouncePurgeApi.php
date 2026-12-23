<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListBouncePurgeResponse400, ListBouncePurgeResponse401, ListBouncePurgeResponse403, ListBouncePurgeResponse404,
    ListBouncePurgeResponse500, MailSettingsBouncePurge, UpdateBouncePurgeResponse400, UpdateBouncePurgeResponse401,
    UpdateBouncePurgeResponse403, UpdateBouncePurgeResponse404, UpdateBouncePurgeResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3MailSettingsBouncePurgeApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsBouncePurge {
        /** @var MailSettingsBouncePurge $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail_settings/bounce_purge',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsBouncePurge::class, 400 => ListBouncePurgeResponse400::class, 401 => ListBouncePurgeResponse401::class, 403 => ListBouncePurgeResponse403::class, 404 => ListBouncePurgeResponse404::class, 500 => ListBouncePurgeResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        MailSettingsBouncePurge|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsBouncePurge {
        /** @var MailSettingsBouncePurge $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/mail_settings/bounce_purge',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsBouncePurge::class, 400 => UpdateBouncePurgeResponse400::class, 401 => UpdateBouncePurgeResponse401::class, 403 => UpdateBouncePurgeResponse403::class, 404 => UpdateBouncePurgeResponse404::class, 500 => UpdateBouncePurgeResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
