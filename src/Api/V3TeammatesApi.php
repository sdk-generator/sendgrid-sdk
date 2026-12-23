<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    DeleteTeammateResponse404, GetTeammateResponse200, InviteTeammateBody, InviteTeammateResponse201,
    InviteTeammateResponse400, ListTeammateResponse200, UpdateTeammateBody, UpdateTeammateResponse200,
    UpdateTeammateResponse400, UpdateTeammateResponse404
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListTeammateQuery;

final class V3TeammatesApi extends SendGridSDK
{
    public static function get(
        ?ListTeammateQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListTeammateResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/teammates',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListTeammateResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        InviteTeammateBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): InviteTeammateResponse201 {
        /** @var InviteTeammateResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/teammates',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => InviteTeammateResponse201::class, 400 => InviteTeammateResponse400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByUsername(
        string $username,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/teammates/{username}',
            path: new UriParams(['username' => $username]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => DeleteTeammateResponse404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByUsername(
        string $username,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetTeammateResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/teammates/{username}',
            path: new UriParams(['username' => $username]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetTeammateResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByUsername(
        string $username,
        UpdateTeammateBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateTeammateResponse200 {
        /** @var UpdateTeammateResponse200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/teammates/{username}',
            path: new UriParams(['username' => $username]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => UpdateTeammateResponse200::class, 400 => UpdateTeammateResponse400::class, 404 => UpdateTeammateResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
