<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ApiKeyResponse, ApiKeysErrorResponse, CreateApiKeyBody, CreateApiKeyResponse201, CreateApiKeyResponse500,
    DeleteApiKeyResponse500, GetApiKeyResponse200, GetApiKeyResponse500, ListApiKeyResponse200, ListApiKeyResponse500,
    UpdateApiKeyBody, UpdateApiKeyNameBody, UpdateApiKeyNameResponse500, UpdateApiKeyResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListApiKeyQuery;

final class V3ApiKeysApi extends SendGridSDK
{
    public static function get(
        ?ListApiKeyQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListApiKeyResponse200 {
        /** @var ListApiKeyResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/api_keys',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListApiKeyResponse200::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => ListApiKeyResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateApiKeyBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CreateApiKeyResponse201 {
        /** @var CreateApiKeyResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/api_keys',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => CreateApiKeyResponse201::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => CreateApiKeyResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByApiKeyId(
        string $api_key_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/api_keys/{api_key_id}',
            path: new UriParams(['api_key_id' => $api_key_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => DeleteApiKeyResponse500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByApiKeyId(
        string $api_key_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetApiKeyResponse200 {
        /** @var GetApiKeyResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/api_keys/{api_key_id}',
            path: new UriParams(['api_key_id' => $api_key_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetApiKeyResponse200::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => GetApiKeyResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByApiKeyId(
        string $api_key_id,
        UpdateApiKeyNameBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ApiKeyResponse {
        /** @var ApiKeyResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/api_keys/{api_key_id}',
            path: new UriParams(['api_key_id' => $api_key_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ApiKeyResponse::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => UpdateApiKeyNameResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByApiKeyId(
        string $api_key_id,
        UpdateApiKeyBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ApiKeyResponse {
        /** @var ApiKeyResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/api_keys/{api_key_id}',
            path: new UriParams(['api_key_id' => $api_key_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ApiKeyResponse::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => UpdateApiKeyResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
