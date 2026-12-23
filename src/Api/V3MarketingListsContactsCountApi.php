<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\ListContactCountMcListsResponse200;

final class V3MarketingListsContactsCountApi extends SendGridSDK
{
    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListContactCountMcListsResponse200 {
        /** @var ListContactCountMcListsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/lists/{id}/contacts/count',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListContactCountMcListsResponse200::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
