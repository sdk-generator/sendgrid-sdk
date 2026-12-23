<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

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
    Response400 as Response4002, Response401 as Response4012, Response403 as Response4032, Response500 as Response5002,
    Response502 as Response5022, Response503 as Response5032, Response504 as Response5042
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
            responses: [204 => null, 400 => Response4002::class, 401 => Response4012::class, 403 => Response4032::class, 500 => Response5002::class, 502 => Response5022::class, 503 => Response5032::class, 504 => Response5042::class],
            connector: self::connection($connector, $server),
        );
    }
}
