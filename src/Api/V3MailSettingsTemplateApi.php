<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListTemplateResponse400, ListTemplateResponse401, ListTemplateResponse403, ListTemplateResponse404,
    ListTemplateResponse500, MailSettingsTemplate200, UpdateTemplateBody, UpdateTemplateResponse200,
    UpdateTemplateResponse400, UpdateTemplateResponse401, UpdateTemplateResponse403, UpdateTemplateResponse404,
    UpdateTemplateResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3MailSettingsTemplateApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsTemplate200 {
        /** @var MailSettingsTemplate200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail_settings/template',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsTemplate200::class, 400 => ListTemplateResponse400::class, 401 => ListTemplateResponse401::class, 403 => ListTemplateResponse403::class, 404 => ListTemplateResponse404::class, 500 => ListTemplateResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        UpdateTemplateBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateTemplateResponse200 {
        /** @var UpdateTemplateResponse200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/mail_settings/template',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => UpdateTemplateResponse200::class, 400 => UpdateTemplateResponse400::class, 401 => UpdateTemplateResponse401::class, 403 => UpdateTemplateResponse403::class, 404 => UpdateTemplateResponse404::class, 500 => UpdateTemplateResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
