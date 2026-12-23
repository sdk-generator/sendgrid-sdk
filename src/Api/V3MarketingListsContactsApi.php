<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\McListsError;
use \SendGridSDK\DTOs\V3\Marketing\Lists\ById\Contacts\Delete\Response202;
use \SendGridSDK\Query\DeleteContactMcListsQuery;

final class V3MarketingListsContactsApi extends SendGridSDK
{
    public static function deleteById(
        string $id,
        DeleteContactMcListsQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response202 {
        /** @var Response202 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/lists/{id}/contacts',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => Response202::class, 400 => McListsError::class, 404 => 'mixed'],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
