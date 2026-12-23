<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateSingleSendResponse400, CreateSingleSendResponse500, DeleteSingleSendResponse404, DeleteSingleSendResponse500,
    DeleteSingleSendsResponse404, DeleteSingleSendsResponse500, DuplicateSingleSendBody, DuplicateSingleSendResponse404,
    DuplicateSingleSendResponse500, GetSingleSendResponse404, GetSingleSendResponse500, ListSingleSendResponse200,
    ListSingleSendResponse500, SinglesendRequest, SinglesendResponse, UpdateSingleSendResponse400,
    UpdateSingleSendResponse404, UpdateSingleSendResponse500
};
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
            responses: [204 => null, 404 => DeleteSingleSendsResponse404::class, 500 => DeleteSingleSendsResponse500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        ?PageSizePageTokenQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSingleSendResponse200 {
        /** @var ListSingleSendResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/singlesends',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSingleSendResponse200::class, 500 => ListSingleSendResponse500::class],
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
            responses: [201 => SinglesendResponse::class, 400 => CreateSingleSendResponse400::class, 500 => CreateSingleSendResponse500::class],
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
            responses: [204 => null, 404 => DeleteSingleSendResponse404::class, 500 => DeleteSingleSendResponse500::class],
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
            responses: [200 => SinglesendResponse::class, 404 => GetSingleSendResponse404::class, 500 => GetSingleSendResponse500::class],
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
            responses: [202 => SinglesendResponse::class, 400 => UpdateSingleSendResponse400::class, 404 => UpdateSingleSendResponse404::class, 500 => UpdateSingleSendResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postById(
        string $id,
        DuplicateSingleSendBody|null $body = null,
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
            responses: [201 => SinglesendResponse::class, 404 => DuplicateSingleSendResponse404::class, 500 => DuplicateSingleSendResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
