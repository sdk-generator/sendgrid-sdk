<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Segments\N20;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{SegmentError, SegmentRefresh202, SegmentRefreshRequest};
use \SendGridSDK\Path\V3\Marketing\Segments\N20\Refresh\BySegmentId;

final class RefreshApi extends SendGridSDK
{
    public static function postBySegmentId(
        BySegmentId $path,
        SegmentRefreshRequest $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SegmentRefresh202 {
        /** @var SegmentRefresh202 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/segments/2.0/refresh/{segment_id}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => SegmentRefresh202::class, 403 => null, 404 => SegmentError::class, 429 => null, 500 => SegmentError::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
