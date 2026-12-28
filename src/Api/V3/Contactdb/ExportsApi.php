<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Contactdb;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{LmcContactdbErrorResponse, RecipientExport};
use \SendGridSDK\DTOs\V3\Contactdb\Exports\Post;
use \SendGridSDK\DTOs\V3\Contactdb\Exports\ById\Get\{Response400 as GetResponse400, Response500 as GetResponse500};
use \SendGridSDK\DTOs\V3\Contactdb\Exports\Get\{Response200, Response400, Response500};
use \SendGridSDK\DTOs\V3\Contactdb\Exports\Post\{
    Response202, Response400 as PostResponse400, Response500 as PostResponse500
};

final class ExportsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/exports',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => Response400::class, 401 => LmcContactdbErrorResponse::class, 403 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response202 {
        /** @var Response202 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/exports',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => Response202::class, 400 => PostResponse400::class, 401 => LmcContactdbErrorResponse::class, 403 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class, 500 => PostResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): RecipientExport {
        /** @var RecipientExport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/exports/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => RecipientExport::class, 400 => GetResponse400::class, 401 => LmcContactdbErrorResponse::class, 403 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
