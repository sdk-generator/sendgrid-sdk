<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User\Webhooks\Security;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Post;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Delete\Response200 as DeleteResponse200;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Get\Response200 as GetResponse200;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch\Response200 as PatchResponse200;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Get\Response200;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Post\Response201;
use \SendGridSDK\Headers\V3\User\Webhooks\Security\Policies\{Get, Post as PoliciesPost};
use \SendGridSDK\Headers\V3\User\Webhooks\Security\Policies\ById\{
    Delete as ByIdDelete, Get as ByIdGet, Patch as ByIdPatch
};
use \SendGridSDK\Query\V3\User\Webhooks\Security\Policies\ById\Delete;

final class PoliciesApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/security/policies',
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
        PoliciesPost $headers = new PoliciesPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/user/webhooks/security/policies',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteById(
        string $id,
        ?Delete $query = null,
        ByIdDelete $headers = new ByIdDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DeleteResponse200 {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/user/webhooks/security/policies/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => DeleteResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        string $id,
        ByIdGet $headers = new ByIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/security/policies/{id}',
            path: new UriParams(['id' => $id]),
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

    public static function patchById(
        string $id,
        Patch|null $body = null,
        ByIdPatch $headers = new ByIdPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchResponse200 {
        return self::call(
            method: Methods::PATCH,
            uri: '/v3/user/webhooks/security/policies/{id}',
            path: new UriParams(['id' => $id]),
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
