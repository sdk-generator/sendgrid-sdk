<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Contacts\Search;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\McContactsErrorResponse;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Emails\Post;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Emails\Post\{Response200, Response500};

final class EmailsApi extends SendGridSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/contacts/search/emails',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => McContactsErrorResponse::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
