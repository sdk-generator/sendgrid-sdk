<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Asm\Groups\ByGroupId\Suppressions;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\SuppressionsRequest;
use \SendGridSDK\Headers\V3\Asm\Groups\ByGroupId\Suppressions\Search\Post;

final class SearchApi extends SendGridSDK
{
    public static function postByGroupId(
        string $group_id,
        SuppressionsRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Strings {
        return self::call(
            method: Methods::POST,
            uri: '/v3/asm/groups/{group_id}/suppressions/search',
            path: new UriParams(['group_id' => $group_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Strings::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
