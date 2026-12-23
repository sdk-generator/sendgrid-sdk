<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ContactDetails3, DeleteContactResponse202, DeleteContactResponse400, DeleteContactResponse500,
    GetContactResponse500, ListContactResponse200, ListContactResponse400, ListContactResponse500,
    McContactsErrorResponse, UpdateContactBody, UpdateContactResponse202, UpdateContactResponse400,
    UpdateContactResponse500
};
use \SendGridSDK\Query\DeleteContactQuery;

final class V3MarketingContactsApi extends SendGridSDK
{
    public static function delete(
        ?DeleteContactQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DeleteContactResponse202 {
        /** @var DeleteContactResponse202 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/contacts',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => DeleteContactResponse202::class, 400 => DeleteContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => DeleteContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListContactResponse200 {
        /** @var ListContactResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListContactResponse200::class, 400 => ListContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => stdClass::class, 500 => ListContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        UpdateContactBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateContactResponse202 {
        /** @var UpdateContactResponse202 $result */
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
            responses: [202 => UpdateContactResponse202::class, 400 => UpdateContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => UpdateContactResponse500::class],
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
            responses: [200 => ContactDetails3::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => null, 500 => GetContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
