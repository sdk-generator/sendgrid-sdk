<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\GetMarketingListResponse404;
use \SendGridSDK\DTOs\{ListDeleteConflict, ListModel};
use \SendGridSDK\DTOs\V3\Marketing\Lists\Post;
use \SendGridSDK\DTOs\V3\Marketing\Lists\ById\Patch;
use \SendGridSDK\DTOs\V3\Marketing\Lists\ById\Delete\{Response200 as Response2002, Response404};
use \SendGridSDK\DTOs\V3\Marketing\Lists\ById\Get\Response200 as Response2003;
use \SendGridSDK\DTOs\V3\Marketing\Lists\ById\Patch\Response400 as Response4002;
use \SendGridSDK\DTOs\V3\Marketing\Lists\Get\Response200;
use \SendGridSDK\DTOs\V3\Marketing\Lists\Post\Response400;
use \SendGridSDK\Query\{DeleteMarketingListQuery, GetMarketingListQuery, ListMarketingListQuery};

final class V3MarketingListsApi extends SendGridSDK
{
    public static function get(
        ?ListMarketingListQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/marketing/lists',
            query: $query,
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
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListModel {
        /** @var ListModel $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/lists',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => ListModel::class, 400 => Response400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?DeleteMarketingListQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2002|null {
        /** @var Response2002|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/lists/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response2002::class, 204 => null, 400 => ListDeleteConflict::class, 404 => Response404::class],
            connector: self::connection($connector, $server),
        );
        return $result;
    }

    public static function getById(
        string $id,
        ?GetMarketingListQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2003 {
        /** @var Response2003 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/lists/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response2003::class, 404 => GetMarketingListResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        Patch|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListModel {
        /** @var ListModel $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/marketing/lists/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListModel::class, 400 => Response4002::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
