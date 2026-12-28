<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\V3\Whitelabel\Domains\ByDomainId\Patch\Response200 as PatchResponse200;
use \SendGridSDK\Collections\V3\Whitelabel\Domains\Get\Response200;
use \SendGridSDK\DTOs\AuthenticatedDomain;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\Post;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Patch;
use \SendGridSDK\Headers\V3\Whitelabel\Domains\{Get as DomainsGet, Post as DomainsPost};
use \SendGridSDK\Headers\V3\Whitelabel\Domains\ByDomainId\{Delete, Get as ByDomainIdGet, Patch as ByDomainIdPatch};
use \SendGridSDK\Query\V3\Whitelabel\Domains\Get;

final class DomainsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        DomainsGet $headers = new DomainsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/domains',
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
        DomainsPost $headers = new DomainsPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AuthenticatedDomain {
        return self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/domains',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => AuthenticatedDomain::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByDomainId(
        string $domain_id,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/whitelabel/domains/{domain_id}',
            path: new UriParams(['domain_id' => $domain_id]),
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

    public static function getByDomainId(
        string $domain_id,
        ByDomainIdGet $headers = new ByDomainIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AuthenticatedDomain {
        return self::call(
            method: Methods::GET,
            uri: '/v3/whitelabel/domains/{domain_id}',
            path: new UriParams(['domain_id' => $domain_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AuthenticatedDomain::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByDomainId(
        string $domain_id,
        Patch|null $body = null,
        ByDomainIdPatch $headers = new ByDomainIdPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchResponse200 {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/whitelabel/domains/{domain_id}',
            path: new UriParams(['domain_id' => $domain_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PatchResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
