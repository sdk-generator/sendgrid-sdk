<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateVerifiedSenderResponse400, CreateVerifiedSenderResponse500, DeleteVerifiedSenderResponse403,
    DeleteVerifiedSenderResponse404, DeleteVerifiedSenderResponse500, ListVerifiedSenderResponse200,
    ListVerifiedSenderResponse500, UpdateVerifiedSenderResponse400, UpdateVerifiedSenderResponse403,
    UpdateVerifiedSenderResponse404, UpdateVerifiedSenderResponse500, VerifiedSenderRequest, VerifiedSenderResponse,
    VerifiedSendersErrorResponse
};
use \SendGridSDK\Query\ListVerifiedSenderQuery;

final class V3VerifiedSendersApi extends SendGridSDK
{
    public static function get(
        ?ListVerifiedSenderQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListVerifiedSenderResponse200 {
        /** @var ListVerifiedSenderResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/verified_senders',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListVerifiedSenderResponse200::class, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => VerifiedSendersErrorResponse::class, 500 => ListVerifiedSenderResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        VerifiedSenderRequest|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): VerifiedSenderResponse {
        /** @var VerifiedSenderResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/verified_senders',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => VerifiedSenderResponse::class, 400 => CreateVerifiedSenderResponse400::class, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => VerifiedSendersErrorResponse::class, 500 => CreateVerifiedSenderResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/verified_senders/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => VerifiedSendersErrorResponse::class, 403 => DeleteVerifiedSenderResponse403::class, 404 => DeleteVerifiedSenderResponse404::class, 500 => DeleteVerifiedSenderResponse500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function patchById(
        string $id,
        VerifiedSenderRequest|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): VerifiedSenderResponse {
        /** @var VerifiedSenderResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/verified_senders/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => VerifiedSenderResponse::class, 400 => UpdateVerifiedSenderResponse400::class, 401 => VerifiedSendersErrorResponse::class, 403 => UpdateVerifiedSenderResponse403::class, 404 => UpdateVerifiedSenderResponse404::class, 500 => UpdateVerifiedSenderResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
