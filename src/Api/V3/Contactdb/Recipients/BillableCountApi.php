<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Contactdb\Recipients;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ContactdbRecipientCount200, LmcContactdbErrorResponse};
use \SendGridSDK\Headers\V3\Contactdb\Recipients\BillableCount\Get;

final class BillableCountApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbRecipientCount200 {
        /** @var ContactdbRecipientCount200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/recipients/billable_count',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactdbRecipientCount200::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
