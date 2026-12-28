<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Segments;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{
    AllSegments200, ErrorsSegmentV2, McSegments20SegmentDeleteConflict, Segment2xx, SegmentUpdate, SegmentWriteV2
};
use \SendGridSDK\Query\V3\Marketing\Segments\N20\Get;
use \SendGridSDK\Query\V3\Marketing\Segments\N20\BySegmentId\Get as BySegmentIdGet;

final class N20Api extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AllSegments200 {
        /** @var AllSegments200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/segments/2.0',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AllSegments200::class, 400 => ErrorsSegmentV2::class, 404 => null, 500 => ErrorsSegmentV2::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        SegmentWriteV2|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Segment2xx {
        /** @var Segment2xx $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/segments/2.0',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Segment2xx::class, 400 => ErrorsSegmentV2::class, 404 => null, 429 => null, 500 => ErrorsSegmentV2::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySegmentId(
        string $segment_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/segments/2.0/{segment_id}',
            path: new UriParams(['segment_id' => $segment_id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => null, 400 => McSegments20SegmentDeleteConflict::class, 404 => null, 500 => ErrorsSegmentV2::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getBySegmentId(
        string $segment_id,
        ?BySegmentIdGet $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Segment2xx {
        /** @var Segment2xx $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/segments/2.0/{segment_id}',
            path: new UriParams(['segment_id' => $segment_id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Segment2xx::class, 400 => ErrorsSegmentV2::class, 500 => ErrorsSegmentV2::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySegmentId(
        string $segment_id,
        SegmentUpdate|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Segment2xx {
        /** @var Segment2xx $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/marketing/segments/2.0/{segment_id}',
            path: new UriParams(['segment_id' => $segment_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Segment2xx::class, 400 => ErrorsSegmentV2::class, 429 => null, 500 => ErrorsSegmentV2::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
