<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Links\ByLinkId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\LinkBranding200;
use \SendGridSDK\DTOs\V3\Whitelabel\Links\ByLinkId\Subuser\Post;

final class SubuserApi extends SendGridSDK
{
    public static function postByLinkId(
        int $link_id,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): LinkBranding200 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/links/{link_id}/subuser',
            path: new UriParams(['link_id' => $link_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => LinkBranding200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
