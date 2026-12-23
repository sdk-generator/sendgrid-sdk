<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ApiKeyResponse, ApiKeysErrorResponse};
use \SendGridSDK\DTOs\V3\ApiKeys\Post;
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\{Patch, Put};
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Delete\Response500 as Response5003;
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Get\{Response200 as Response2002, Response500 as Response5004};
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Patch\Response500 as Response5005;
use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Put\Response500 as Response5006;
use \SendGridSDK\DTOs\V3\ApiKeys\Get\{Response200, Response500};
use \SendGridSDK\DTOs\V3\ApiKeys\Post\{Response201, Response500 as Response5002};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListApiKeyQuery;

final class V3ApiKeysApi extends SendGridSDK
{
    public static function get(
        ?ListApiKeyQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
            responses: [201 => Response201::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => Response5002::class],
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
            responses: [204 => null, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => Response5003::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByApiKeyId(
        string $api_key_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2002 {
        /** @var Response2002 $result */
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
            responses: [200 => Response2002::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => Response5004::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByApiKeyId(
        string $api_key_id,
        Patch|null $body = null,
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
            responses: [200 => ApiKeyResponse::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => Response5005::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByApiKeyId(
        string $api_key_id,
        Put|null $body = null,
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
            responses: [200 => ApiKeyResponse::class, 400 => ApiKeysErrorResponse::class, 401 => ApiKeysErrorResponse::class, 403 => ApiKeysErrorResponse::class, 404 => ApiKeysErrorResponse::class, 500 => Response5006::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
