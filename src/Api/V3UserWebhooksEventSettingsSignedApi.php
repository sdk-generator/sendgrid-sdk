<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    GetSignedEventWebhookResponse200, GetSignedEventWebhookResponse404, UpdateSignedEventWebhookBody,
    UpdateSignedEventWebhookResponse200, UpdateSignedEventWebhookResponse404
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3UserWebhooksEventSettingsSignedApi extends SendGridSDK
{
    public static function getById(
        string $id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetSignedEventWebhookResponse200 {
        /** @var GetSignedEventWebhookResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/event/settings/signed/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetSignedEventWebhookResponse200::class, 404 => GetSignedEventWebhookResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        UpdateSignedEventWebhookBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateSignedEventWebhookResponse200 {
        /** @var UpdateSignedEventWebhookResponse200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/user/webhooks/event/settings/signed/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => UpdateSignedEventWebhookResponse200::class, 404 => UpdateSignedEventWebhookResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
