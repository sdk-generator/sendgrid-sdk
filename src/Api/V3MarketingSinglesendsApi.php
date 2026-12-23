<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{SinglesendRequest, SinglesendResponse};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Post;
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Delete\{Response404 as Response4042, Response500 as Response5004};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Get\{Response404 as Response4043, Response500 as Response5005};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Patch\{
    Response400 as Response4002, Response404 as Response4044, Response500 as Response5006
};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Post\{Response404 as Response4045, Response500 as Response5007};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Delete\{Response404, Response500};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Get\{Response200, Response500 as Response5002};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Post\{Response400, Response500 as Response5003};
use \SendGridSDK\Query\{DeleteSingleSendsQuery, PageSizePageTokenQuery};

final class V3MarketingSinglesendsApi extends SendGridSDK
{
    public static function delete(
        ?DeleteSingleSendsQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/singlesends',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        ?PageSizePageTokenQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/singlesends',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 500 => Response5002::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        SinglesendRequest|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SinglesendResponse {
        /** @var SinglesendResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/singlesends',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => SinglesendResponse::class, 400 => Response400::class, 500 => Response5003::class],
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
            uri: '/v3/marketing/singlesends/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => Response4042::class, 500 => Response5004::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SinglesendResponse {
        /** @var SinglesendResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/singlesends/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SinglesendResponse::class, 404 => Response4043::class, 500 => Response5005::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        SinglesendRequest|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SinglesendResponse {
        /** @var SinglesendResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/marketing/singlesends/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => SinglesendResponse::class, 400 => Response4002::class, 404 => Response4044::class, 500 => Response5006::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postById(
        string $id,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SinglesendResponse {
        /** @var SinglesendResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/singlesends/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => SinglesendResponse::class, 404 => Response4045::class, 500 => Response5007::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
