<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\MailSettings;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\MailSettingsAddressWhitelabel200;
use \SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch;
use \SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Get\{
    Response400, Response401, Response403, Response404, Response500
};
use \SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch\{
    Response400 as PatchResponse400, Response401 as PatchResponse401, Response403 as PatchResponse403, Response404 as
    PatchResponse404, Response500 as PatchResponse500
};
use \SendGridSDK\Headers\V3\MailSettings\AddressWhitelist\{Get, Patch as AddressWhitelistPatch};

final class AddressWhitelistApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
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
            responses: [200 => MailSettingsAddressWhitelabel200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        Patch|null $body = null,
        AddressWhitelistPatch $headers = new AddressWhitelistPatch(),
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
            responses: [200 => MailSettingsAddressWhitelabel200::class, 400 => PatchResponse400::class, 401 => PatchResponse401::class, 403 => PatchResponse403::class, 404 => PatchResponse404::class, 500 => PatchResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
