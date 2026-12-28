<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{McSendersErrorResponse, Sender, SenderRequest};
use \SendGridSDK\DTOs\V3\Marketing\Senders\Post;
use \SendGridSDK\DTOs\V3\Marketing\Senders\Get\Response200;
use \SendGridSDK\DTOs\V3\Marketing\Senders\Post\Response500;
use \SendGridSDK\Headers\V3\Marketing\Senders\{Get, Post as SendersPost};
use \SendGridSDK\Headers\V3\Marketing\Senders\ById\{Delete, Get as ByIdGet, Patch};

final class SendersApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/senders',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => McSendersErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        SendersPost $headers = new SendersPost(),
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
            responses: [201 => Sender::class, 401 => McSendersErrorResponse::class, 403 => McSendersErrorResponse::class, 404 => McSendersErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        int $id,
        Delete $headers = new Delete(),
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
        ByIdGet $headers = new ByIdGet(),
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
        Patch $headers = new Patch(),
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
