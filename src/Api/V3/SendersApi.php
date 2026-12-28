<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{SenderId, SenderIdRequest};
use \SendGridSDK\DTOs\V3\Senders\Post;
use \SendGridSDK\DTOs\V3\Senders\BySenderId\Delete\{Response403, Response404};
use \SendGridSDK\DTOs\V3\Senders\BySenderId\Get\Response404 as GetResponse404;
use \SendGridSDK\DTOs\V3\Senders\BySenderId\Patch\{
    Response400 as PatchResponse400, Response403 as PatchResponse403, Response404 as PatchResponse404
};
use \SendGridSDK\DTOs\V3\Senders\Get\Response200;
use \SendGridSDK\DTOs\V3\Senders\Post\Response400;
use \SendGridSDK\Headers\V3\Senders\{Get, Post as SendersPost};
use \SendGridSDK\Headers\V3\Senders\BySenderId\{Delete, Get as BySenderIdGet, Patch};

final class SendersApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/senders',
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

    public static function post(
        Post|null $body = null,
        SendersPost $headers = new SendersPost(),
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
            responses: [201 => SenderId::class, 400 => Response400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySenderId(
        int $sender_id,
        Delete $headers = new Delete(),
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
            responses: [204 => null, 403 => Response403::class, 404 => Response404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getBySenderId(
        int $sender_id,
        BySenderIdGet $headers = new BySenderIdGet(),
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
            responses: [200 => SenderId::class, 404 => GetResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySenderId(
        int $sender_id,
        SenderIdRequest|null $body = null,
        Patch $headers = new Patch(),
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
            responses: [200 => SenderId::class, 400 => PatchResponse400::class, 403 => PatchResponse403::class, 404 => PatchResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
