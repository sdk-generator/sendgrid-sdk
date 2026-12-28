<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\PartnerSettings\Get\Response200;
use \SendGridSDK\Headers\V3\PartnerSettings\Get as PartnerSettingsGet;
use \SendGridSDK\Query\V3\PartnerSettings\Get;

final class PartnerSettingsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        PartnerSettingsGet $headers = new PartnerSettingsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/partner_settings',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
