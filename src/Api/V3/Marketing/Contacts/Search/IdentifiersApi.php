<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Contacts\Search;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ContactsError, McContactsErrorResponse};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post\{Response200, Response500};
use \SendGridSDK\Path\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType;

final class IdentifiersApi extends SendGridSDK
{
    public static function postByIdentifierType(
        ByIdentifierType $path,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 400 => ContactsError::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => ContactsError::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
