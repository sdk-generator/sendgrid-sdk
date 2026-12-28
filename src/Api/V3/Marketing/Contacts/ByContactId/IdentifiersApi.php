<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Contacts\ByContactId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\McContactsErrorResponse;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\ByContactId\Identifiers\Delete;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\ByContactId\Identifiers\Delete\{Response202, Response400, Response500};

final class IdentifiersApi extends SendGridSDK
{
    public static function deleteByContactId(
        string $contact_id,
        Delete|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response202 {
        /** @var Response202 $result */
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
            responses: [202 => Response202::class, 400 => Response400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
