<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ListRecipientForSegmentResponse200, LmcContactdbErrorResponse};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListRecipientForSegmentQuery;

final class V3ContactdbSegmentsRecipientsApi extends SendGridSDK
{
    public static function getBySegmentId(
        int $segment_id,
        ?ListRecipientForSegmentQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListRecipientForSegmentResponse200 {
        /** @var ListRecipientForSegmentResponse200 $result */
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
            responses: [200 => ListRecipientForSegmentResponse200::class, 400 => stdClass::class, 401 => LmcContactdbErrorResponse::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
