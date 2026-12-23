<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{SenderId, SenderIdRequest};
use \SendGridSDK\DTOs\V3\Senders\Post;
use \SendGridSDK\DTOs\V3\Senders\BySenderId\Delete\{Response403, Response404};
use \SendGridSDK\DTOs\V3\Senders\BySenderId\Get\Response404 as Response4042;
use \SendGridSDK\DTOs\V3\Senders\BySenderId\Patch\{
    Response400 as Response4002, Response403 as Response4032, Response404 as Response4043
};
use \SendGridSDK\DTOs\V3\Senders\Get\Response200;
use \SendGridSDK\DTOs\V3\Senders\Post\Response400;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3SendersApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
            responses: [201 => SenderId::class, 400 => Response400::class],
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
            responses: [204 => null, 403 => Response403::class, 404 => Response404::class],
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
            responses: [200 => SenderId::class, 404 => Response4042::class],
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
            responses: [200 => SenderId::class, 400 => Response4002::class, 403 => Response4032::class, 404 => Response4043::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
