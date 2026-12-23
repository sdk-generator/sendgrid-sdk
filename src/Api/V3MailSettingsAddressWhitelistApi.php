<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListAddressWhitelistResponse400, ListAddressWhitelistResponse401, ListAddressWhitelistResponse403,
    ListAddressWhitelistResponse404, ListAddressWhitelistResponse500, MailSettingsAddressWhitelabel200,
    UpdateAddressWhitelistBody, UpdateAddressWhitelistResponse400, UpdateAddressWhitelistResponse401,
    UpdateAddressWhitelistResponse403, UpdateAddressWhitelistResponse404, UpdateAddressWhitelistResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3MailSettingsAddressWhitelistApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsAddressWhitelabel200 {
        /** @var MailSettingsAddressWhitelabel200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail_settings/address_whitelist',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsAddressWhitelabel200::class, 400 => ListAddressWhitelistResponse400::class, 401 => ListAddressWhitelistResponse401::class, 403 => ListAddressWhitelistResponse403::class, 404 => ListAddressWhitelistResponse404::class, 500 => ListAddressWhitelistResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        UpdateAddressWhitelistBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailSettingsAddressWhitelabel200 {
        /** @var MailSettingsAddressWhitelabel200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/mail_settings/address_whitelist',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailSettingsAddressWhitelabel200::class, 400 => UpdateAddressWhitelistResponse400::class, 401 => UpdateAddressWhitelistResponse401::class, 403 => UpdateAddressWhitelistResponse403::class, 404 => UpdateAddressWhitelistResponse404::class, 500 => UpdateAddressWhitelistResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
