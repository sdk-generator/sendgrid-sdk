<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User\Webhooks\Event;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\EventWebhookTestRequest;
use \SendGridSDK\Headers\V3\User\Webhooks\Event\Test\Post;

final class TestApi extends SendGridSDK
{
    public static function post(
        EventWebhookTestRequest|null $body = null,
        Post $headers = new Post(),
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
