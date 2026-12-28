<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Partners;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\AccountProvisioningCatalog;
use \SendGridSDK\DTOs\V3\Partners\Offerings\Get\{
    Response400, Response401, Response403, Response404, Response500, Response502, Response503, Response504
};

final class OfferingsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AccountProvisioningCatalog {
        /** @var AccountProvisioningCatalog $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/partners/offerings',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AccountProvisioningCatalog::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class, 502 => Response502::class, 503 => Response503::class, 504 => Response504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
