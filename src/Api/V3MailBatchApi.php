<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{MailBatchResponse, MailErrorResponse};
use \SendGridSDK\Headers\OnBehalfOfHeaders2085cf27;

final class V3MailBatchApi extends SendGridSDK
{
    public static function post(
        OnBehalfOfHeaders2085cf27 $headers = new OnBehalfOfHeaders2085cf27(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailBatchResponse {
        /** @var MailBatchResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/mail/batch',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => MailBatchResponse::class, 400 => MailErrorResponse::class, 401 => MailErrorResponse::class, 403 => MailErrorResponse::class, 404 => MailErrorResponse::class, 405 => MailErrorResponse::class, 500 => MailErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBatchId(
        string $batch_id,
        OnBehalfOfHeaders2085cf27 $headers = new OnBehalfOfHeaders2085cf27(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MailBatchResponse {
        /** @var MailBatchResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail/batch/{batch_id}',
            path: new UriParams(['batch_id' => $batch_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => MailBatchResponse::class, 400 => MailErrorResponse::class, 401 => MailErrorResponse::class, 403 => MailErrorResponse::class, 405 => MailErrorResponse::class, 500 => MailErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
