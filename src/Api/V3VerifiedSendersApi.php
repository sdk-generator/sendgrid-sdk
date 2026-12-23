<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{VerifiedSenderRequest, VerifiedSenderResponse, VerifiedSendersErrorResponse};
use \SendGridSDK\DTOs\V3\VerifiedSenders\ById\Delete\{Response403, Response404, Response500 as Response5003};
use \SendGridSDK\DTOs\V3\VerifiedSenders\ById\Patch\{
    Response400 as Response4002, Response403 as Response4032, Response404 as Response4042, Response500 as Response5004
};
use \SendGridSDK\DTOs\V3\VerifiedSenders\Get\{Response200, Response500};
use \SendGridSDK\DTOs\V3\VerifiedSenders\Post\{Response400, Response500 as Response5002};
use \SendGridSDK\Query\ListVerifiedSenderQuery;

final class V3VerifiedSendersApi extends SendGridSDK
{
    public static function get(
        ?ListVerifiedSenderQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/verified_senders',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => VerifiedSendersErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        VerifiedSenderRequest|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): VerifiedSenderResponse {
        /** @var VerifiedSenderResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/verified_senders',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => VerifiedSenderResponse::class, 400 => Response400::class, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => VerifiedSendersErrorResponse::class, 500 => Response5002::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/verified_senders/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => VerifiedSendersErrorResponse::class, 403 => Response403::class, 404 => Response404::class, 500 => Response5003::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function patchById(
        string $id,
        VerifiedSenderRequest|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): VerifiedSenderResponse {
        /** @var VerifiedSenderResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/verified_senders/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => VerifiedSenderResponse::class, 400 => Response4002::class, 401 => VerifiedSendersErrorResponse::class, 403 => Response4032::class, 404 => Response4042::class, 500 => Response5004::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
