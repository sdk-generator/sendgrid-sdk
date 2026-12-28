<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{SinglesendRequest, SinglesendResponse};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Post;
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Delete\{
    Response404 as DeleteResponse404, Response500 as DeleteResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Get\{
    Response404 as GetResponse404, Response500 as ByIdGetResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Patch\{
    Response400 as PatchResponse400, Response404 as PatchResponse404, Response500 as PatchResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Post\{
    Response404 as PostResponse404, Response500 as ByIdPostResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Delete\{Response404, Response500};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Get\{Response200, Response500 as GetResponse500};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Post\{Response400, Response500 as PostResponse500};
use \SendGridSDK\Query\V3\Marketing\Singlesends\{Delete, Get};

final class SinglesendsApi extends SendGridSDK
{
    public static function delete(
        ?Delete $query = null,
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
        ?Get $query = null,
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
            responses: [200 => Response200::class, 500 => GetResponse500::class],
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
            responses: [201 => SinglesendResponse::class, 400 => Response400::class, 500 => PostResponse500::class],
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
            responses: [204 => null, 404 => DeleteResponse404::class, 500 => DeleteResponse500::class],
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
            responses: [200 => SinglesendResponse::class, 404 => GetResponse404::class, 500 => ByIdGetResponse500::class],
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
            responses: [202 => SinglesendResponse::class, 400 => PatchResponse400::class, 404 => PatchResponse404::class, 500 => PatchResponse500::class],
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
            responses: [201 => SinglesendResponse::class, 404 => PostResponse404::class, 500 => ByIdPostResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
