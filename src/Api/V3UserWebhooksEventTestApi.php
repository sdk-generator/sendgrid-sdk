<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\EventWebhookTestRequest;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3UserWebhooksEventTestApi extends SendGridSDK
{
    public static function post(
        EventWebhookTestRequest|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/user/webhooks/event/test',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }
}
