<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{
    EmailLogsGetMessageByIdResponse, EmailLogsGetMessagesByFilterRequest, EmailLogsGetMessagesByFilterResponse,
    LogsErrorResponse
};
use \SendGridSDK\Query\GetMessageByIdQuery;

final class V3LogsApi extends SendGridSDK
{
    public static function post(
        EmailLogsGetMessagesByFilterRequest $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): EmailLogsGetMessagesByFilterResponse|LogsErrorResponse|null {
        /** @var EmailLogsGetMessagesByFilterResponse|LogsErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/logs',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => EmailLogsGetMessagesByFilterResponse::class, 400 => LogsErrorResponse::class, 403 => LogsErrorResponse::class, 429 => LogsErrorResponse::class, 'default' => LogsErrorResponse::class],
            connector: self::connection($connector, $server),
        );
        return $result;
    }

    public static function getBySgMessageId(
        string $sg_message_id,
        ?GetMessageByIdQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): EmailLogsGetMessageByIdResponse|LogsErrorResponse|null {
        /** @var EmailLogsGetMessageByIdResponse|LogsErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/logs/{sg_message_id}',
            path: new UriParams(['sg_message_id' => $sg_message_id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => EmailLogsGetMessageByIdResponse::class, 400 => LogsErrorResponse::class, 403 => LogsErrorResponse::class, 404 => LogsErrorResponse::class, 429 => LogsErrorResponse::class, 'default' => LogsErrorResponse::class],
            connector: self::connection($connector, $server),
        );
        return $result;
    }
}
