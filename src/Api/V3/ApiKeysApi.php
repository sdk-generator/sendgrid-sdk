<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ApiKeyResponse, ApiKeysErrorResponse};
use \SendGridSDK\DTOs\V3\ApiKeys\Post;
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\{Patch, Put};
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Delete\Response500 as DeleteResponse500;
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Get\{Response200 as GetResponse200, Response500 as GetResponse500};
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Patch\Response500 as PatchResponse500;
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Put\Response500 as PutResponse500;
use \SendGridSDK\DTOs\V3\ApiKeys\Get\{Response200, Response500};
use \SendGridSDK\DTOs\V3\ApiKeys\Post\{Response201, Response500 as PostResponse500};
use \SendGridSDK\Headers\V3\ApiKeys\{Get as ApiKeysGet, Post as ApiKeysPost};
use \SendGridSDK\Headers\V3\ApiKeys\ByApiKeyId\{
    Delete, Get as ByApiKeyIdGet, Patch as ByApiKeyIdPatch, Put as ByApiKeyIdPut
};
use \SendGridSDK\Query\V3\ApiKeys\Get;

final class ApiKeysApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ApiKeysGet $headers = new ApiKeysGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ApiKeysPost $headers = new ApiKeysPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => PostResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByApiKeyId(
        string $api_key_id,
        Delete $headers = new Delete(),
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
            responses: [204 => null, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => DeleteResponse500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByApiKeyId(
        string $api_key_id,
        ByApiKeyIdGet $headers = new ByApiKeyIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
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
            responses: [200 => GetResponse200::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByApiKeyId(
        string $api_key_id,
        Patch|null $body = null,
        ByApiKeyIdPatch $headers = new ByApiKeyIdPatch(),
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
            responses: [200 => ApiKeyResponse::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => PatchResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByApiKeyId(
        string $api_key_id,
        Put|null $body = null,
        ByApiKeyIdPut $headers = new ByApiKeyIdPut(),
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
            responses: [200 => ApiKeyResponse::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => PutResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
