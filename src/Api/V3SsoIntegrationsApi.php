<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\{ListSsoIntegrationResponse200, SsoErrorResponse};
use \SendGridSDK\DTOs\{PostPatchIntegrationRequest, SsoIntegration};
use \SendGridSDK\Query\SiQuery;

final class V3SsoIntegrationsApi extends SendGridSDK
{
    public static function get(
        ?SiQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSsoIntegrationResponse200 {
        /** @var ListSsoIntegrationResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/sso/integrations',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSsoIntegrationResponse200::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        PostPatchIntegrationRequest|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SsoIntegration {
        /** @var SsoIntegration $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/sso/integrations',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SsoIntegration::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/sso/integrations/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getById(
        string $id,
        ?SiQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SsoIntegration {
        /** @var SsoIntegration $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/sso/integrations/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SsoIntegration::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        PostPatchIntegrationRequest|null $body = null,
        ?SiQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SsoIntegration {
        /** @var SsoIntegration $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/sso/integrations/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SsoIntegration::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
