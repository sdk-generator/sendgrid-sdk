<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User\Webhooks\Event\Settings;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\EventWebhookAllResponse;
use \SendGridSDK\Headers\V3\User\Webhooks\Event\Settings\All\Get as AllGet;
use \SendGridSDK\Query\V3\User\Webhooks\Event\Settings\All\Get;

final class AllApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        AllGet $headers = new AllGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): EventWebhookAllResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/event/settings/all',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => EventWebhookAllResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
