<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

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
    Response400 as Response4002, Response401 as Response4012, Response403 as Response4032, Response404 as Response4042,
    Response500 as Response5002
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
            responses: [200 => MailSettingsAddressWhitelabel200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        Patch|null $body = null,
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
            responses: [200 => MailSettingsAddressWhitelabel200::class, 400 => Response4002::class, 401 => Response4012::class, 403 => Response4032::class, 404 => Response4042::class, 500 => Response5002::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
