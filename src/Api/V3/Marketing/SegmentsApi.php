<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{FullSegment, McSegmentsErrorResponse, McSegmentsSegmentDeleteConflict};
use \SendGridSDK\DTOs\V3\Marketing\Segments\BySegmentId\Delete\{Response404, Response500 as DeleteResponse500};
use \SendGridSDK\DTOs\V3\Marketing\Segments\BySegmentId\Get\{
    Response404 as GetResponse404, Response500 as GetResponse500
};
use \SendGridSDK\DTOs\V3\Marketing\Segments\Get\{Response200, Response500};
use \SendGridSDK\Path\V3\Marketing\Segments\BySegmentId;
use \SendGridSDK\Query\V3\Marketing\Segments\Get;
use \SendGridSDK\Query\V3\Marketing\Segments\BySegmentId\Get as BySegmentIdGet;

final class SegmentsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/segments',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => McSegmentsErrorResponse::class, 403 => McSegmentsErrorResponse::class, 404 => McSegmentsErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySegmentId(
        BySegmentId $path,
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
            responses: [202 => stdClass::class, 400 => McSegmentsSegmentDeleteConflict::class, 401 => McSegmentsErrorResponse::class, 403 => McSegmentsErrorResponse::class, 404 => Response404::class, 500 => DeleteResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySegmentId(
        BySegmentId $path,
        ?BySegmentIdGet $query = null,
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
            responses: [200 => FullSegment::class, 401 => McSegmentsErrorResponse::class, 403 => McSegmentsErrorResponse::class, 404 => GetResponse404::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
