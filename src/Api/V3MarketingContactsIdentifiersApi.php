<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    DeleteContactIdentifierBody, DeleteContactIdentifierResponse202, DeleteContactIdentifierResponse400,
    DeleteContactIdentifierResponse500, McContactsErrorResponse
};

final class V3MarketingContactsIdentifiersApi extends SendGridSDK
{
    public static function deleteByContactId(
        string $contact_id,
        DeleteContactIdentifierBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DeleteContactIdentifierResponse202 {
        /** @var DeleteContactIdentifierResponse202 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/contacts/{contact_id}/identifiers',
            path: new UriParams(['contact_id' => $contact_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => DeleteContactIdentifierResponse202::class, 400 => DeleteContactIdentifierResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => DeleteContactIdentifierResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
