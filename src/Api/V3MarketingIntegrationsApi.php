<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{Integration, IntegrationInput, IntegrationPatch};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Get\{
    Response403 as Response4034, Response404 as Response4042, Response500 as Response5004
};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Patch\{
    Response400 as Response4003, Response403 as Response4035, Response404 as Response4043, Response500 as Response5005
};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\Delete\{Response400, Response403, Response404, Response500};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\Get\{
    Response200, Response403 as Response4032, Response500 as Response5002
};
use \SendGridSDK\DTOs\V3\Marketing\Integrations\Post\{
    Response400 as Response4002, Response403 as Response4033, Response500 as Response5003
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
            responses: [200 => Response200::class, 403 => Response4032::class, 500 => Response5002::class],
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
            responses: [201 => Integration::class, 400 => Response4002::class, 403 => Response4033::class, 500 => Response5003::class],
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
            responses: [200 => Integration::class, 403 => Response4034::class, 404 => Response4042::class, 500 => Response5004::class],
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
            responses: [200 => Integration::class, 400 => Response4003::class, 403 => Response4035::class, 404 => Response4043::class, 500 => Response5005::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
