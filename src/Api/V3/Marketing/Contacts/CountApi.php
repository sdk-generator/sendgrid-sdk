<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Contacts;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\McContactsErrorResponse;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Count\Get\{Response200, Response500};

final class CountApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/count',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
