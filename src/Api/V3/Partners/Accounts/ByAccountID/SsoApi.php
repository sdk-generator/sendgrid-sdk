<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Partners\Accounts\ByAccountID;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Sso\Post\{
    Response401, Response403, Response404, Response500, Response502, Response503, Response504
};

final class SsoApi extends SendGridSDK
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
            responses: [303 => null, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class, 502 => Response502::class, 503 => Response503::class, 504 => Response504::class, '2XX' => null],
            connector: self::connection($connector, $server),
        );
    }
}
