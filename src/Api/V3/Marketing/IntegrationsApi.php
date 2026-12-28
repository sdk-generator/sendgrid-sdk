<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{Integration, IntegrationInput, IntegrationPatch};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Get\{
    Response403 as ByIdGetResponse403, Response404 as GetResponse404, Response500 as ByIdGetResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Patch\{
    Response400 as PatchResponse400, Response403 as PatchResponse403, Response404 as PatchResponse404, Response500 as
    PatchResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\Delete\{Response400, Response403, Response404, Response500};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\Get\{
    Response200, Response403 as GetResponse403, Response500 as GetResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\Post\{
    Response400 as PostResponse400, Response403 as PostResponse403, Response500 as PostResponse500
};
use \SendGridSDK\Query\V3\Marketing\Integrations\Delete;

final class IntegrationsApi extends SendGridSDK
{
    public static function delete(
        Delete $query,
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
            responses: [204 => null, 400 => Response400::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/integrations',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 403 => GetResponse403::class, 500 => GetResponse500::class],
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
            responses: [201 => Integration::class, 400 => PostResponse400::class, 403 => PostResponse403::class, 500 => PostResponse500::class],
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
            responses: [200 => Integration::class, 403 => ByIdGetResponse403::class, 404 => GetResponse404::class, 500 => ByIdGetResponse500::class],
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
            responses: [200 => Integration::class, 400 => PatchResponse400::class, 403 => PatchResponse403::class, 404 => PatchResponse404::class, 500 => PatchResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
