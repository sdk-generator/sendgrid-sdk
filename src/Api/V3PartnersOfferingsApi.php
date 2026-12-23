<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AccountProvisioningCatalog, ListOfferingResponse400, ListOfferingResponse401, ListOfferingResponse403,
    ListOfferingResponse404, ListOfferingResponse500, ListOfferingResponse502, ListOfferingResponse503,
    ListOfferingResponse504
};

final class V3PartnersOfferingsApi extends SendGridSDK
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
            responses: [200 => AccountProvisioningCatalog::class, 400 => ListOfferingResponse400::class, 401 => ListOfferingResponse401::class, 403 => ListOfferingResponse403::class, 404 => ListOfferingResponse404::class, 500 => ListOfferingResponse500::class, 502 => ListOfferingResponse502::class, 503 => ListOfferingResponse503::class, 504 => ListOfferingResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
