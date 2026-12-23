<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\{ListAuthenticatedDomainResponse200, UpdateAuthenticatedDomainResponse200};
use \SendGridSDK\DTOs\AuthenticatedDomain;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\Post;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Patch;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListAuthenticatedDomainQuery;

final class V3WhitelabelDomainsApi extends SendGridSDK
{
    public static function get(
        ?ListAuthenticatedDomainQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAuthenticatedDomainResponse200 {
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
            responses: [200 => ListAuthenticatedDomainResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateAuthenticatedDomainResponse200 {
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
            responses: [200 => UpdateAuthenticatedDomainResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
