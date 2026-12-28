<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Contacts;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ContactImport, McContactsErrorResponse};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\ById\Get\{
    Response400 as GetResponse400, Response500 as GetResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put\{Response200, Response400, Response404, Response500};

final class ImportsApi extends SendGridSDK
{
    public static function put(
        Put|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/marketing/contacts/imports',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => Response400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactImport {
        /** @var ContactImport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/imports/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactImport::class, 400 => GetResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
