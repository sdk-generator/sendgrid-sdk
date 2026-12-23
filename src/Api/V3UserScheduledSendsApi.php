<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\{GetScheduledSendResponse200, ListScheduledSendResponse200};
use \SendGridSDK\DTOs\{ScheduledSendStatus, ScheduledSendsErrorResponse};
use \SendGridSDK\DTOs\V3\User\ScheduledSends\Post;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Patch;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Delete\Response500 as Response5003;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Get\Response500 as Response5004;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Patch\Response500 as Response5005;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\Get\Response500;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\Post\Response500 as Response5002;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3UserScheduledSendsApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListScheduledSendResponse200 {
        /** @var ListScheduledSendResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/scheduled_sends',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListScheduledSendResponse200::class, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ScheduledSendStatus {
        /** @var ScheduledSendStatus $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/user/scheduled_sends',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => ScheduledSendStatus::class, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => Response5002::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByBatchId(
        string $batch_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/user/scheduled_sends/{batch_id}',
            path: new UriParams(['batch_id' => $batch_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => Response5003::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByBatchId(
        string $batch_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetScheduledSendResponse200 {
        /** @var GetScheduledSendResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/scheduled_sends/{batch_id}',
            path: new UriParams(['batch_id' => $batch_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetScheduledSendResponse200::class, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => Response5004::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByBatchId(
        string $batch_id,
        Patch|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::PATCH,
            uri: '/v3/user/scheduled_sends/{batch_id}',
            path: new UriParams(['batch_id' => $batch_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => Response5005::class],
            connector: self::connection($connector, $server),
        );
    }
}
