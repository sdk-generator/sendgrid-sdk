<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AddIntegrationResponse400, AddIntegrationResponse403, AddIntegrationResponse500, DeleteIntegrationResponse400,
    DeleteIntegrationResponse403, DeleteIntegrationResponse404, DeleteIntegrationResponse500,
    FindIntegrationByIdResponse403, FindIntegrationByIdResponse404, FindIntegrationByIdResponse500,
    GetIntegrationsByUserResponse200, GetIntegrationsByUserResponse403, GetIntegrationsByUserResponse500, Integration,
    IntegrationInput, IntegrationPatch, UpdateIntegrationResponse400, UpdateIntegrationResponse403,
    UpdateIntegrationResponse404, UpdateIntegrationResponse500
};
use \SendGridSDK\Query\DeleteIntegrationQuery;

final class V3MarketingIntegrationsApi extends SendGridSDK
{
    public static function delete(
        DeleteIntegrationQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/integrations',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => DeleteIntegrationResponse400::class, 403 => DeleteIntegrationResponse403::class, 404 => DeleteIntegrationResponse404::class, 500 => DeleteIntegrationResponse500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetIntegrationsByUserResponse200 {
        /** @var GetIntegrationsByUserResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/integrations',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetIntegrationsByUserResponse200::class, 403 => GetIntegrationsByUserResponse403::class, 500 => GetIntegrationsByUserResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        IntegrationInput $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Integration {
        /** @var Integration $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/integrations',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Integration::class, 400 => AddIntegrationResponse400::class, 403 => AddIntegrationResponse403::class, 500 => AddIntegrationResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Integration {
        /** @var Integration $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/integrations/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Integration::class, 403 => FindIntegrationByIdResponse403::class, 404 => FindIntegrationByIdResponse404::class, 500 => FindIntegrationByIdResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        IntegrationPatch $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Integration {
        /** @var Integration $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/marketing/integrations/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Integration::class, 400 => UpdateIntegrationResponse400::class, 403 => UpdateIntegrationResponse403::class, 404 => UpdateIntegrationResponse404::class, 500 => UpdateIntegrationResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
