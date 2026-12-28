<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ContactDetails3, McContactsErrorResponse};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Put;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\ById\Get\Response500 as ByIdGetResponse500;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Delete\{Response202, Response400, Response500};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Get\{
    Response200, Response400 as GetResponse400, Response500 as GetResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Put\{
    Response202 as PutResponse202, Response400 as PutResponse400, Response500 as PutResponse500
};
use \SendGridSDK\Query\V3\Marketing\Contacts\Delete;

final class ContactsApi extends SendGridSDK
{
    public static function delete(
        ?Delete $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response202 {
        /** @var Response202 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/contacts',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => Response202::class, 400 => Response400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => GetResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => stdClass::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        Put|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PutResponse202 {
        /** @var PutResponse202 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/marketing/contacts',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => PutResponse202::class, 400 => PutResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => PutResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactDetails3 {
        /** @var ContactDetails3 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactDetails3::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => null, 500 => ByIdGetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
