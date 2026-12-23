<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    DeleteSegmentMcSegmentsResponse404, DeleteSegmentMcSegmentsResponse500, FullSegment,
    GetSegmentMcSegmentsResponse404, GetSegmentMcSegmentsResponse500, ListSegmentMcSegmentsResponse200,
    ListSegmentMcSegmentsResponse500, McSegmentsErrorResponse, McSegmentsSegmentDeleteConflict
};
use \SendGridSDK\Path\SegmentIdPathd341b5df;
use \SendGridSDK\Query\{GetSegmentMcSegmentsQuery, ListSegmentMcSegmentsQuery};

final class V3MarketingSegmentsApi extends SendGridSDK
{
    public static function get(
        ?ListSegmentMcSegmentsQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSegmentMcSegmentsResponse200 {
        /** @var ListSegmentMcSegmentsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/segments',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSegmentMcSegmentsResponse200::class, 401 => McSegmentsErrorResponse::class, 403 => McSegmentsErrorResponse::class, 404 => McSegmentsErrorResponse::class, 500 => ListSegmentMcSegmentsResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySegmentId(
        SegmentIdPathd341b5df $path,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): stdClass {
        /** @var stdClass $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/segments/{segment_id}',
            path: $path,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => stdClass::class, 400 => McSegmentsSegmentDeleteConflict::class, 401 => McSegmentsErrorResponse::class, 403 => McSegmentsErrorResponse::class, 404 => DeleteSegmentMcSegmentsResponse404::class, 500 => DeleteSegmentMcSegmentsResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySegmentId(
        SegmentIdPathd341b5df $path,
        ?GetSegmentMcSegmentsQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): FullSegment {
        /** @var FullSegment $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/segments/{segment_id}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => FullSegment::class, 401 => McSegmentsErrorResponse::class, 403 => McSegmentsErrorResponse::class, 404 => GetSegmentMcSegmentsResponse404::class, 500 => GetSegmentMcSegmentsResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
