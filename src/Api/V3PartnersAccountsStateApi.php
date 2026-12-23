<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AccountProvisioningStateRead, AccountProvisioningStateWrite, GetAccountStateResponse400, GetAccountStateResponse401,
    GetAccountStateResponse403, GetAccountStateResponse404, GetAccountStateResponse500, GetAccountStateResponse502,
    GetAccountStateResponse503, GetAccountStateResponse504, UpdateAccountStateResponse400,
    UpdateAccountStateResponse401, UpdateAccountStateResponse403, UpdateAccountStateResponse500,
    UpdateAccountStateResponse502, UpdateAccountStateResponse503, UpdateAccountStateResponse504
};

final class V3PartnersAccountsStateApi extends SendGridSDK
{
    public static function getByAccountID(
        string $accountID,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AccountProvisioningStateRead {
        /** @var AccountProvisioningStateRead $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/partners/accounts/{accountID}/state',
            path: new UriParams(['accountID' => $accountID]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AccountProvisioningStateRead::class, 400 => GetAccountStateResponse400::class, 401 => GetAccountStateResponse401::class, 403 => GetAccountStateResponse403::class, 404 => GetAccountStateResponse404::class, 500 => GetAccountStateResponse500::class, 502 => GetAccountStateResponse502::class, 503 => GetAccountStateResponse503::class, 504 => GetAccountStateResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAccountID(
        string $accountID,
        AccountProvisioningStateWrite $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/v3/partners/accounts/{accountID}/state',
            path: new UriParams(['accountID' => $accountID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => UpdateAccountStateResponse400::class, 401 => UpdateAccountStateResponse401::class, 403 => UpdateAccountStateResponse403::class, 500 => UpdateAccountStateResponse500::class, 502 => UpdateAccountStateResponse502::class, 503 => UpdateAccountStateResponse503::class, 504 => UpdateAccountStateResponse504::class],
            connector: self::connection($connector, $server),
        );
    }
}
