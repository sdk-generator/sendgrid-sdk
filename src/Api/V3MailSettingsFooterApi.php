<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListFooterResponse400, ListFooterResponse401, ListFooterResponse403, ListFooterResponse404, ListFooterResponse500,
    MailSettingsFooter, UpdateFooterResponse400, UpdateFooterResponse401, UpdateFooterResponse403,
    UpdateFooterResponse404, UpdateFooterResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3MailSettingsFooterApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsFooter {
        /** @var MailSettingsFooter $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail_settings/footer',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsFooter::class, 400 => ListFooterResponse400::class, 401 => ListFooterResponse401::class, 403 => ListFooterResponse403::class, 404 => ListFooterResponse404::class, 500 => ListFooterResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        MailSettingsFooter|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsFooter {
        /** @var MailSettingsFooter $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/mail_settings/footer',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsFooter::class, 400 => UpdateFooterResponse400::class, 401 => UpdateFooterResponse401::class, 403 => UpdateFooterResponse403::class, 404 => UpdateFooterResponse404::class, 500 => UpdateFooterResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
