<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AuthenticateAccountResponse401, AuthenticateAccountResponse403, AuthenticateAccountResponse404,
    AuthenticateAccountResponse500, AuthenticateAccountResponse502, AuthenticateAccountResponse503,
    AuthenticateAccountResponse504
};

final class V3PartnersAccountsSsoApi extends SendGridSDK
{
    public static function postByAccountID(
        string $accountID,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/partners/accounts/{accountID}/sso',
            path: new UriParams(['accountID' => $accountID]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [303 => null, 401 => AuthenticateAccountResponse401::class, 403 => AuthenticateAccountResponse403::class, 404 => AuthenticateAccountResponse404::class, 500 => AuthenticateAccountResponse500::class, 502 => AuthenticateAccountResponse502::class, 503 => AuthenticateAccountResponse503::class, 504 => AuthenticateAccountResponse504::class, '2XX' => null],
            connector: self::connection($connector, $server),
        );
    }
}
