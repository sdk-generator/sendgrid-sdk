<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Partners\Accounts\ByAccountID;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{AccountProvisioningStateRead, AccountProvisioningStateWrite};
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Get\{
    Response400, Response401, Response403, Response404, Response500, Response502, Response503, Response504
};
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response403 as PutResponse403, Response500 as
    PutResponse500, Response502 as PutResponse502, Response503 as PutResponse503, Response504 as PutResponse504
};

final class StateApi extends SendGridSDK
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
            responses: [200 => AccountProvisioningStateRead::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class, 502 => Response502::class, 503 => Response503::class, 504 => Response504::class],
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
            responses: [204 => null, 400 => PutResponse400::class, 401 => PutResponse401::class, 403 => PutResponse403::class, 500 => PutResponse500::class, 502 => PutResponse502::class, 503 => PutResponse503::class, 504 => PutResponse504::class],
            connector: self::connection($connector, $server),
        );
    }
}
