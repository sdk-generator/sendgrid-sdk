<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListSubuserResponse200;
use \SendGridSDK\DTOs\{SubuserPost, SubusersErrorResponse};
use \SendGridSDK\DTOs\V3\Subusers\Post;
use \SendGridSDK\DTOs\V3\Subusers\BySubuserName\Patch;
use \SendGridSDK\Query\ListSubuserQuery;

final class V3SubusersApi extends SendGridSDK
{
    public static function get(
        ?ListSubuserQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSubuserResponse200 {
        /** @var ListSubuserResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/subusers',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSubuserResponse200::class, 401 => SubusersErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SubuserPost {
        /** @var SubuserPost $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/subusers',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SubuserPost::class, 400 => SubusersErrorResponse::class, 401 => SubusersErrorResponse::class, 403 => SubusersErrorResponse::class, 500 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySubuserName(
        string $subuser_name,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/subusers/{subuser_name}',
            path: new UriParams(['subuser_name' => $subuser_name]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => SubusersErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function patchBySubuserName(
        string $subuser_name,
        Patch|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::PATCH,
            uri: '/v3/subusers/{subuser_name}',
            path: new UriParams(['subuser_name' => $subuser_name]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => SubusersErrorResponse::class, 401 => SubusersErrorResponse::class, 500 => SubusersErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }
}
