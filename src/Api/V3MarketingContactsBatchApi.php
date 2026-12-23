<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListBatchedContactBody, ListBatchedContactResponse200, ListBatchedContactResponse500, McContactsErrorResponse
};

final class V3MarketingContactsBatchApi extends SendGridSDK
{
    public static function post(
        ListBatchedContactBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListBatchedContactResponse200 {
        /** @var ListBatchedContactResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/contacts/batch',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListBatchedContactResponse200::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => stdClass::class, 500 => ListBatchedContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
