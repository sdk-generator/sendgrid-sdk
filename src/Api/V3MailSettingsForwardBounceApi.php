<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListForwardBounceResponse400, ListForwardBounceResponse401, ListForwardBounceResponse403,
    ListForwardBounceResponse404, ListForwardBounceResponse500, MailSettingsForwardBounce,
    UpdateForwardBounceResponse400, UpdateForwardBounceResponse401, UpdateForwardBounceResponse403,
    UpdateForwardBounceResponse404, UpdateForwardBounceResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3MailSettingsForwardBounceApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsForwardBounce {
        /** @var MailSettingsForwardBounce $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail_settings/forward_bounce',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsForwardBounce::class, 400 => ListForwardBounceResponse400::class, 401 => ListForwardBounceResponse401::class, 403 => ListForwardBounceResponse403::class, 404 => ListForwardBounceResponse404::class, 500 => ListForwardBounceResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        MailSettingsForwardBounce|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsForwardBounce {
        /** @var MailSettingsForwardBounce $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/mail_settings/forward_bounce',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsForwardBounce::class, 400 => UpdateForwardBounceResponse400::class, 401 => UpdateForwardBounceResponse401::class, 403 => UpdateForwardBounceResponse403::class, 404 => UpdateForwardBounceResponse404::class, 500 => UpdateForwardBounceResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
