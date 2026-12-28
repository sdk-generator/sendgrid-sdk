<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Teammates\Post;
use \SendGridSDK\DTOs\V3\Teammates\ByUsername\Patch;
use \SendGridSDK\DTOs\V3\Teammates\ByUsername\Delete\Response404;
use \SendGridSDK\DTOs\V3\Teammates\ByUsername\Get\Response200 as GetResponse200;
use \SendGridSDK\DTOs\V3\Teammates\ByUsername\Patch\{
    Response200 as PatchResponse200, Response400 as PatchResponse400, Response404 as PatchResponse404
};
use \SendGridSDK\DTOs\V3\Teammates\Get\Response200;
use \SendGridSDK\DTOs\V3\Teammates\Post\{Response201, Response400};
use \SendGridSDK\Headers\V3\Teammates\{Get as TeammatesGet, Post as TeammatesPost};
use \SendGridSDK\Headers\V3\Teammates\ByUsername\{Delete, Get as ByUsernameGet, Patch as ByUsernamePatch};
use \SendGridSDK\Query\V3\Teammates\Get;

final class TeammatesApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        TeammatesGet $headers = new TeammatesGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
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
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post|null $body = null,
        TeammatesPost $headers = new TeammatesPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => Response400::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByUsername(
        string $username,
        Delete $headers = new Delete(),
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
            responses: [204 => null, 404 => Response404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByUsername(
        string $username,
        ByUsernameGet $headers = new ByUsernameGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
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
            responses: [200 => GetResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByUsername(
        string $username,
        Patch|null $body = null,
        ByUsernamePatch $headers = new ByUsernamePatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchResponse200 {
        /** @var PatchResponse200 $result */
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
            responses: [200 => PatchResponse200::class, 400 => PatchResponse400::class, 404 => PatchResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
