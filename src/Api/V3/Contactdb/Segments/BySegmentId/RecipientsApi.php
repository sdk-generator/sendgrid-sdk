<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Contactdb\Segments\BySegmentId;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\LmcContactdbErrorResponse;
use \SendGridSDK\DTOs\V3\Contactdb\Segments\BySegmentId\Recipients\Get\Response200;
use \SendGridSDK\Headers\V3\Contactdb\Segments\BySegmentId\Recipients\Get as RecipientsGet;
use \SendGridSDK\Query\V3\Contactdb\Segments\BySegmentId\Recipients\Get;

final class RecipientsApi extends SendGridSDK
{
    public static function getBySegmentId(
        int $segment_id,
        ?Get $query = null,
        RecipientsGet $headers = new RecipientsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/segments/{segment_id}/recipients',
            path: new UriParams(['segment_id' => $segment_id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => stdClass::class, 401 => LmcContactdbErrorResponse::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
