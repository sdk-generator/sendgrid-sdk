<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AccountProvisioningAccountId, CreateAccountBody, CreateAccountResponse400, CreateAccountResponse401,
    CreateAccountResponse403, CreateAccountResponse500, CreateAccountResponse502, CreateAccountResponse503,
    CreateAccountResponse504, DeleteAccountResponse400, DeleteAccountResponse401, DeleteAccountResponse403,
    DeleteAccountResponse404, DeleteAccountResponse500, DeleteAccountResponse502, DeleteAccountResponse503,
    DeleteAccountResponse504, ListAccountResponse200, ListAccountResponse400, ListAccountResponse401,
    ListAccountResponse403, ListAccountResponse404, ListAccountResponse500, ListAccountResponse502,
    ListAccountResponse503, ListAccountResponse504
};
use \SendGridSDK\Headers\TTestAccountHeaders;
use \SendGridSDK\Query\ListAccountQuery;

final class V3PartnersAccountsApi extends SendGridSDK
{
    public static function get(
        ?ListAccountQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListAccountResponse200 {
        /** @var ListAccountResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/partners/accounts',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAccountResponse200::class, 400 => ListAccountResponse400::class, 401 => ListAccountResponse401::class, 403 => ListAccountResponse403::class, 404 => ListAccountResponse404::class, 500 => ListAccountResponse500::class, 502 => ListAccountResponse502::class, 503 => ListAccountResponse503::class, 504 => ListAccountResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateAccountBody $body,
        TTestAccountHeaders $headers = new TTestAccountHeaders(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AccountProvisioningAccountId {
        /** @var AccountProvisioningAccountId $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/partners/accounts',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => AccountProvisioningAccountId::class, 400 => CreateAccountResponse400::class, 401 => CreateAccountResponse401::class, 403 => CreateAccountResponse403::class, 500 => CreateAccountResponse500::class, 502 => CreateAccountResponse502::class, 503 => CreateAccountResponse503::class, 504 => CreateAccountResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByAccountID(
        string $accountID,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/partners/accounts/{accountID}',
            path: new UriParams(['accountID' => $accountID]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => DeleteAccountResponse400::class, 401 => DeleteAccountResponse401::class, 403 => DeleteAccountResponse403::class, 404 => DeleteAccountResponse404::class, 500 => DeleteAccountResponse500::class, 502 => DeleteAccountResponse502::class, 503 => DeleteAccountResponse503::class, 504 => DeleteAccountResponse504::class],
            connector: self::connection($connector, $server),
        );
    }
}
