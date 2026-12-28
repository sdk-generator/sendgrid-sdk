<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Contactdb;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ContactdbSegments, ContactdbSegmentsId200, LmcContactdbErrorResponse};
use \SendGridSDK\DTOs\V3\Contactdb\Segments\BySegmentId\Patch;
use \SendGridSDK\DTOs\V3\Contactdb\Segments\Get\Response200;
use \SendGridSDK\Headers\V3\Contactdb\Segments\{Get, Post};
use \SendGridSDK\Headers\V3\Contactdb\Segments\BySegmentId\{
    Delete as BySegmentIdDelete, Get as BySegmentIdGet, Patch as BySegmentIdPatch
};
use \SendGridSDK\Query\V3\Contactdb\Segments\BySegmentId\Delete;

final class SegmentsApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/segments',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        ContactdbSegments|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbSegmentsId200 {
        /** @var ContactdbSegmentsId200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/segments',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactdbSegmentsId200::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySegmentId(
        int $segment_id,
        ?Delete $query = null,
        BySegmentIdDelete $headers = new BySegmentIdDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/contactdb/segments/{segment_id}',
            path: new UriParams(['segment_id' => $segment_id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getBySegmentId(
        int $segment_id,
        BySegmentIdGet $headers = new BySegmentIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbSegments {
        /** @var ContactdbSegments $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/segments/{segment_id}',
            path: new UriParams(['segment_id' => $segment_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactdbSegments::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySegmentId(
        int $segment_id,
        Patch|null $body = null,
        BySegmentIdPatch $headers = new BySegmentIdPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbSegments {
        /** @var ContactdbSegments $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/contactdb/segments/{segment_id}',
            path: new UriParams(['segment_id' => $segment_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactdbSegments::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
