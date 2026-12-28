<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\MailSettings\Get\{
    Response200, Response400, Response401, Response403, Response404, Response500
};
use \SendGridSDK\Headers\V3\MailSettings\Get as MailSettingsGet;
use \SendGridSDK\Query\V3\MailSettings\Get;

final class MailSettingsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        MailSettingsGet $headers = new MailSettingsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail_settings',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
