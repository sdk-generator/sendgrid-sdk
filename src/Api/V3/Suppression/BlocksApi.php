<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Suppression;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\BlocksResponse;
use \SendGridSDK\DTOs\V3\Suppression\Blocks\Delete;
use \SendGridSDK\Headers\V3\Suppression\Blocks\{Delete as BlocksDelete, Get as BlocksGet};
use \SendGridSDK\Headers\V3\Suppression\Blocks\ByEmail\{Delete as ByEmailDelete, Get as ByEmailGet};
use \SendGridSDK\Query\V3\Suppression\Blocks\Get;

final class BlocksApi extends SendGridSDK
{
    public static function delete(
        Delete|null $body = null,
        BlocksDelete $headers = new BlocksDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/blocks',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        ?Get $query = null,
        BlocksGet $headers = new BlocksGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): BlocksResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/blocks',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => BlocksResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByEmail(
        string $email,
        ByEmailDelete $headers = new ByEmailDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/blocks/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByEmail(
        string $email,
        ByEmailGet $headers = new ByEmailGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): BlocksResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/blocks/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => BlocksResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
