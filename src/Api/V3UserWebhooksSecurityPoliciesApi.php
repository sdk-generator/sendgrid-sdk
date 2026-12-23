<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Post;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Delete\Response200 as Response2002;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Get\Response200 as Response2003;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch\Response200 as Response2004;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Get\Response200;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Post\Response201;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\DeleteSecurityPolicyQuery;

final class V3UserWebhooksSecurityPoliciesApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
        ?DeleteSecurityPolicyQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2002 {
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
            responses: [200 => Response2002::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        string $id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2003 {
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
            responses: [200 => Response2003::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchById(
        string $id,
        Patch|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2004 {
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
            responses: [200 => Response2004::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
