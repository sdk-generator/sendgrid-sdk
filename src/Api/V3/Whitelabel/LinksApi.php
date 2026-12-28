<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\LinkBranding200Array;
use \SendGridSDK\DTOs\LinkBranding200;
use \SendGridSDK\DTOs\V3\Whitelabel\Links\Post;
use \SendGridSDK\DTOs\V3\Whitelabel\Links\ById\Patch;
use \SendGridSDK\Headers\V3\Whitelabel\Links\{Get as LinksGet, Post as LinksPost};
use \SendGridSDK\Headers\V3\Whitelabel\Links\ById\{Delete, Get as ByIdGet, Patch as ByIdPatch};
use \SendGridSDK\Query\V3\Whitelabel\Links\Get;

final class LinksApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        LinksGet $headers = new LinksGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LinkBranding200Array {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/links',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => LinkBranding200Array::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post|null $body = null,
        LinksPost $headers = new LinksPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LinkBranding200 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/links',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => LinkBranding200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteById(
        int $id,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/whitelabel/links/{id}',
            path: new UriParams(['id' => $id]),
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

    public static function getById(
        int $id,
        ByIdGet $headers = new ByIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LinkBranding200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/links/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => LinkBranding200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchById(
        int $id,
        Patch|null $body = null,
        ByIdPatch $headers = new ByIdPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LinkBranding200 {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/whitelabel/links/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => LinkBranding200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
