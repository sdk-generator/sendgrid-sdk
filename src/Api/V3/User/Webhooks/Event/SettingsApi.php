<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User\Webhooks\Event;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{EventWebhookNoDatesResponse, EventWebhookRequest, EventWebhookUnsignedResponse};
use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Delete\Response404;
use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Get\Response404 as GetResponse404;
use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Patch\{
    Response400 as PatchResponse400, Response404 as PatchResponse404
};
use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Post\Response400;
use \SendGridSDK\Headers\V3\User\Webhooks\Event\Settings\Post;
use \SendGridSDK\Headers\V3\User\Webhooks\Event\Settings\ById\{Delete, Get as ByIdGet, Patch as ByIdPatch};
use \SendGridSDK\Query\V3\User\Webhooks\Event\Settings\ById\{Get, Patch};

final class SettingsApi extends SendGridSDK
{
    public static function post(
        EventWebhookRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): EventWebhookUnsignedResponse {
        /** @var EventWebhookUnsignedResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/user/webhooks/event/settings',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => EventWebhookUnsignedResponse::class, 400 => Response400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/user/webhooks/event/settings/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => Response404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getById(
        string $id,
        ?Get $query = null,
        ByIdGet $headers = new ByIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): EventWebhookNoDatesResponse {
        /** @var EventWebhookNoDatesResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/event/settings/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => EventWebhookNoDatesResponse::class, 404 => GetResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        EventWebhookRequest|null $body = null,
        ?Patch $query = null,
        ByIdPatch $headers = new ByIdPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): EventWebhookUnsignedResponse {
        /** @var EventWebhookUnsignedResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/user/webhooks/event/settings/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => EventWebhookUnsignedResponse::class, 400 => PatchResponse400::class, 404 => PatchResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
