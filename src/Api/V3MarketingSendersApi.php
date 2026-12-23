<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateSenderMcSendersBody, CreateSenderMcSendersResponse500, ListSenderMcSendersResponse200, McSendersErrorResponse,
    Sender, SenderRequest
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3MarketingSendersApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSenderMcSendersResponse200 {
        /** @var ListSenderMcSendersResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/senders',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSenderMcSendersResponse200::class, 404 => McSendersErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateSenderMcSendersBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Sender {
        /** @var Sender $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/senders',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Sender::class, 401 => McSendersErrorResponse::class, 403 => McSendersErrorResponse::class, 404 => McSendersErrorResponse::class, 500 => CreateSenderMcSendersResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        int $id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/senders/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 403 => McSendersErrorResponse::class, 404 => McSendersErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getById(
        int $id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Sender {
        /** @var Sender $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/senders/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Sender::class, 404 => McSendersErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        int $id,
        SenderRequest|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Sender {
        /** @var Sender $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/marketing/senders/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Sender::class, 400 => McSendersErrorResponse::class, 403 => McSendersErrorResponse::class, 404 => McSendersErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
