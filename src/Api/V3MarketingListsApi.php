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
use \SendGridSDK\DTO\{
    CreateMarketingListBody, CreateMarketingListResponse400, DeleteMarketingListResponse200,
    DeleteMarketingListResponse404, GetMarketingListResponse200, ListDeleteConflict, ListMarketingListResponse200,
    ListModel, UpdateMarketingListBody, UpdateMarketingListResponse400
};
use \SendGridSDK\Query\{DeleteMarketingListQuery, GetMarketingListQuery, ListMarketingListQuery};

final class V3MarketingListsApi extends SendGridSDK
{
    public static function get(
        ?ListMarketingListQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListMarketingListResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/marketing/lists',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListMarketingListResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateMarketingListBody|null $body = null,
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
            responses: [201 => ListModel::class, 400 => CreateMarketingListResponse400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?DeleteMarketingListQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DeleteMarketingListResponse200|null {
        /** @var DeleteMarketingListResponse200|null $result */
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
            responses: [200 => DeleteMarketingListResponse200::class, 204 => null, 400 => ListDeleteConflict::class, 404 => DeleteMarketingListResponse404::class],
            connector: self::connection($connector, $server),
        );
        return $result;
    }

    public static function getById(
        string $id,
        ?GetMarketingListQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetMarketingListResponse200 {
        /** @var GetMarketingListResponse200 $result */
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
            responses: [200 => GetMarketingListResponse200::class, 404 => GetMarketingListResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        UpdateMarketingListBody|null $body = null,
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
            responses: [200 => ListModel::class, 400 => UpdateMarketingListResponse400::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
