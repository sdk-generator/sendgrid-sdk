<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AddAccountIpsBody, AddAccountIpsResponse201, AddAccountIpsResponse400, AddAccountIpsResponse401,
    AddAccountIpsResponse403, AddAccountIpsResponse404, AddAccountIpsResponse500, AddAccountIpsResponse502,
    AddAccountIpsResponse503, AddAccountIpsResponse504, ListAccountIpsResponse200, ListAccountIpsResponse400,
    ListAccountIpsResponse401, ListAccountIpsResponse403, ListAccountIpsResponse404, ListAccountIpsResponse500,
    ListAccountIpsResponse502, ListAccountIpsResponse503, ListAccountIpsResponse504, RemoveAccountIpsBody,
    RemoveAccountIpsResponse400, RemoveAccountIpsResponse401, RemoveAccountIpsResponse403, RemoveAccountIpsResponse404,
    RemoveAccountIpsResponse500, RemoveAccountIpsResponse502, RemoveAccountIpsResponse503, RemoveAccountIpsResponse504
};
use \SendGridSDK\Query\ListAccountIpsQuery;

final class V3PartnersAccountsIpsApi extends SendGridSDK
{
    public static function deleteByAccountID(
        string $accountID,
        RemoveAccountIpsBody $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/partners/accounts/{accountID}/ips',
            path: new UriParams(['accountID' => $accountID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => RemoveAccountIpsResponse400::class, 401 => RemoveAccountIpsResponse401::class, 403 => RemoveAccountIpsResponse403::class, 404 => RemoveAccountIpsResponse404::class, 500 => RemoveAccountIpsResponse500::class, 502 => RemoveAccountIpsResponse502::class, 503 => RemoveAccountIpsResponse503::class, 504 => RemoveAccountIpsResponse504::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByAccountID(
        string $accountID,
        ?ListAccountIpsQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAccountIpsResponse200 {
        /** @var ListAccountIpsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/partners/accounts/{accountID}/ips',
            path: new UriParams(['accountID' => $accountID]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAccountIpsResponse200::class, 400 => ListAccountIpsResponse400::class, 401 => ListAccountIpsResponse401::class, 403 => ListAccountIpsResponse403::class, 404 => ListAccountIpsResponse404::class, 500 => ListAccountIpsResponse500::class, 502 => ListAccountIpsResponse502::class, 503 => ListAccountIpsResponse503::class, 504 => ListAccountIpsResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByAccountID(
        string $accountID,
        AddAccountIpsBody $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AddAccountIpsResponse201 {
        /** @var AddAccountIpsResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/partners/accounts/{accountID}/ips',
            path: new UriParams(['accountID' => $accountID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => AddAccountIpsResponse201::class, 400 => AddAccountIpsResponse400::class, 401 => AddAccountIpsResponse401::class, 403 => AddAccountIpsResponse403::class, 404 => AddAccountIpsResponse404::class, 500 => AddAccountIpsResponse500::class, 502 => AddAccountIpsResponse502::class, 503 => AddAccountIpsResponse503::class, 504 => AddAccountIpsResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
