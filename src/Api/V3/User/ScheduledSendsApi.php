<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ScheduledSendStatusArray;
use \SendGridSDK\DTOs\{ScheduledSendStatus, ScheduledSendsErrorResponse};
use \SendGridSDK\DTOs\V3\User\ScheduledSends\Post;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Patch;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Delete\Response500 as DeleteResponse500;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Get\Response500 as GetResponse500;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Patch\Response500 as PatchResponse500;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\Get\Response500;
use \SendGridSDK\DTOs\V3\User\ScheduledSends\Post\Response500 as PostResponse500;
use \SendGridSDK\Headers\V3\User\ScheduledSends\{Get, Post as ScheduledSendsPost};
use \SendGridSDK\Headers\V3\User\ScheduledSends\ByBatchId\{Delete, Get as ByBatchIdGet, Patch as ByBatchIdPatch};

final class ScheduledSendsApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ScheduledSendStatusArray {
        /** @var ScheduledSendStatusArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/scheduled_sends',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ScheduledSendStatusArray::class, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ScheduledSendsPost $headers = new ScheduledSendsPost(),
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
            responses: [201 => ScheduledSendStatus::class, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => PostResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByBatchId(
        string $batch_id,
        Delete $headers = new Delete(),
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
            responses: [204 => null, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => DeleteResponse500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByBatchId(
        string $batch_id,
        ByBatchIdGet $headers = new ByBatchIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ScheduledSendStatusArray {
        /** @var ScheduledSendStatusArray $result */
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
            responses: [200 => ScheduledSendStatusArray::class, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByBatchId(
        string $batch_id,
        Patch|null $body = null,
        ByBatchIdPatch $headers = new ByBatchIdPatch(),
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
            responses: [204 => null, 400 => ScheduledSendsErrorResponse::class, 401 => ScheduledSendsErrorResponse::class, 403 => ScheduledSendsErrorResponse::class, 404 => ScheduledSendsErrorResponse::class, 500 => PatchResponse500::class],
            connector: self::connection($connector, $server),
        );
    }
}
