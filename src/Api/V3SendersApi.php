<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateSenderBody, CreateSenderResponse400, DeleteSenderResponse403, DeleteSenderResponse404, GetSenderResponse404,
    ListSenderResponse200, SenderId, SenderIdRequest, UpdateSenderResponse400, UpdateSenderResponse403,
    UpdateSenderResponse404
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3SendersApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSenderResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/senders',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSenderResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateSenderBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SenderId {
        /** @var SenderId $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/senders',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => SenderId::class, 400 => CreateSenderResponse400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySenderId(
        int $sender_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/senders/{sender_id}',
            path: new UriParams(['sender_id' => $sender_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 403 => DeleteSenderResponse403::class, 404 => DeleteSenderResponse404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getBySenderId(
        int $sender_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SenderId {
        /** @var SenderId $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/senders/{sender_id}',
            path: new UriParams(['sender_id' => $sender_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SenderId::class, 404 => GetSenderResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySenderId(
        int $sender_id,
        SenderIdRequest|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SenderId {
        /** @var SenderId $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/senders/{sender_id}',
            path: new UriParams(['sender_id' => $sender_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SenderId::class, 400 => UpdateSenderResponse400::class, 403 => UpdateSenderResponse403::class, 404 => UpdateSenderResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
