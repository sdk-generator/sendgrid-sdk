<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ContactExport, McContactsErrorResponse};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Post;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\ById\Get\{Response400 as Response4003, Response500 as Response5003};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get\{Response200, Response400, Response500};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Post\{
    Response202, Response400 as Response4002, Response500 as Response5002
};

final class V3MarketingContactsExportsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/exports',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => Response400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => Response500::class],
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
            uri: '/v3/marketing/contacts/exports',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => Response202::class, 400 => Response4002::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => Response5002::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactExport {
        /** @var ContactExport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/exports/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactExport::class, 400 => Response4003::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => Response5003::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
