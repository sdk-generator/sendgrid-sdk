<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ListContactCountResponse200, ListContactCountResponse500, McContactsErrorResponse};

final class V3MarketingContactsCountApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListContactCountResponse200 {
        /** @var ListContactCountResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/count',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListContactCountResponse200::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => ListContactCountResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
