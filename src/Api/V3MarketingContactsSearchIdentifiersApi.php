<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ContactsError, GetContactByIdentifiersBody, GetContactByIdentifiersResponse200, GetContactByIdentifiersResponse500,
    McContactsErrorResponse
};
use \SendGridSDK\Path\IdentifierTypePath;

final class V3MarketingContactsSearchIdentifiersApi extends SendGridSDK
{
    public static function postByIdentifierType(
        IdentifierTypePath $path,
        GetContactByIdentifiersBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetContactByIdentifiersResponse200 {
        /** @var GetContactByIdentifiersResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/contacts/search/identifiers/{identifier_type}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetContactByIdentifiersResponse200::class, 400 => ContactsError::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => ContactsError::class, 500 => GetContactByIdentifiersResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
