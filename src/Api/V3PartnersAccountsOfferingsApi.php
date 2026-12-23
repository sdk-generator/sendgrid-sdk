<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AccountProvisioningAssignedOfferingList, AccountProvisioningOfferingList, ListAccountOfferingResponse400,
    ListAccountOfferingResponse401, ListAccountOfferingResponse403, ListAccountOfferingResponse404,
    ListAccountOfferingResponse500, ListAccountOfferingResponse502, ListAccountOfferingResponse503,
    ListAccountOfferingResponse504, UpdateAccountOfferingBody, UpdateAccountOfferingResponse400,
    UpdateAccountOfferingResponse401, UpdateAccountOfferingResponse403, UpdateAccountOfferingResponse500,
    UpdateAccountOfferingResponse502, UpdateAccountOfferingResponse503, UpdateAccountOfferingResponse504
};

final class V3PartnersAccountsOfferingsApi extends SendGridSDK
{
    public static function getByAccountID(
        string $accountID,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AccountProvisioningAssignedOfferingList {
        /** @var AccountProvisioningAssignedOfferingList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/partners/accounts/{accountID}/offerings',
            path: new UriParams(['accountID' => $accountID]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AccountProvisioningAssignedOfferingList::class, 400 => ListAccountOfferingResponse400::class, 401 => ListAccountOfferingResponse401::class, 403 => ListAccountOfferingResponse403::class, 404 => ListAccountOfferingResponse404::class, 500 => ListAccountOfferingResponse500::class, 502 => ListAccountOfferingResponse502::class, 503 => ListAccountOfferingResponse503::class, 504 => ListAccountOfferingResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAccountID(
        string $accountID,
        UpdateAccountOfferingBody $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AccountProvisioningOfferingList {
        /** @var AccountProvisioningOfferingList $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/partners/accounts/{accountID}/offerings',
            path: new UriParams(['accountID' => $accountID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AccountProvisioningOfferingList::class, 400 => UpdateAccountOfferingResponse400::class, 401 => UpdateAccountOfferingResponse401::class, 403 => UpdateAccountOfferingResponse403::class, 500 => UpdateAccountOfferingResponse500::class, 502 => UpdateAccountOfferingResponse502::class, 503 => UpdateAccountOfferingResponse503::class, 504 => UpdateAccountOfferingResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
