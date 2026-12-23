<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateSecurityPolicyBody, CreateSecurityPolicyResponse201, DeleteSecurityPolicyResponse200,
    GetSecurityPolicyResponse200, ListAllSecurityPoliciesResponse200, UpdateSecurityPolicyBody,
    UpdateSecurityPolicyResponse200
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\DeleteSecurityPolicyQuery;

final class V3UserWebhooksSecurityPoliciesApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAllSecurityPoliciesResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/security/policies',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAllSecurityPoliciesResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateSecurityPolicyBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CreateSecurityPolicyResponse201 {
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
            responses: [201 => CreateSecurityPolicyResponse201::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteById(
        string $id,
        ?DeleteSecurityPolicyQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DeleteSecurityPolicyResponse200 {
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
            responses: [200 => DeleteSecurityPolicyResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        string $id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetSecurityPolicyResponse200 {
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
            responses: [200 => GetSecurityPolicyResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchById(
        string $id,
        UpdateSecurityPolicyBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateSecurityPolicyResponse200 {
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
            responses: [200 => UpdateSecurityPolicyResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
