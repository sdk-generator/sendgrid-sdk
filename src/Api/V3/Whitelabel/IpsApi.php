<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ReverseDnsArray;
use \SendGridSDK\DTOs\ReverseDns;
use \SendGridSDK\DTOs\V3\Whitelabel\Ips\Post;
use \SendGridSDK\Headers\V3\Whitelabel\Ips\{Get as IpsGet, Post as IpsPost};
use \SendGridSDK\Headers\V3\Whitelabel\Ips\ById\{Delete, Get as ByIdGet};
use \SendGridSDK\Query\V3\Whitelabel\Ips\Get;

final class IpsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        IpsGet $headers = new IpsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ReverseDnsArray {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/ips',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ReverseDnsArray::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post|null $body = null,
        IpsPost $headers = new IpsPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ReverseDns {
        return self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/ips',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => ReverseDns::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteById(
        string $id,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/whitelabel/ips/{id}',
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
        string $id,
        ByIdGet $headers = new ByIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ReverseDns {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/ips/{id}',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ReverseDns::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
