<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListForwardSpamResponse400, ListForwardSpamResponse401, ListForwardSpamResponse403, ListForwardSpamResponse404,
    ListForwardSpamResponse500, MailSettingsForwardSpam, UpdateForwardSpamResponse400, UpdateForwardSpamResponse401,
    UpdateForwardSpamResponse403, UpdateForwardSpamResponse404, UpdateForwardSpamResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3MailSettingsForwardSpamApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsForwardSpam {
        /** @var MailSettingsForwardSpam $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail_settings/forward_spam',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsForwardSpam::class, 400 => ListForwardSpamResponse400::class, 401 => ListForwardSpamResponse401::class, 403 => ListForwardSpamResponse403::class, 404 => ListForwardSpamResponse404::class, 500 => ListForwardSpamResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        MailSettingsForwardSpam|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsForwardSpam {
        /** @var MailSettingsForwardSpam $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/mail_settings/forward_spam',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsForwardSpam::class, 400 => UpdateForwardSpamResponse400::class, 401 => UpdateForwardSpamResponse401::class, 403 => UpdateForwardSpamResponse403::class, 404 => UpdateForwardSpamResponse404::class, 500 => UpdateForwardSpamResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
