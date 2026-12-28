<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Dns;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Whitelabel\Dns\Email\Post;
use \SendGridSDK\DTOs\V3\Whitelabel\Dns\Email\Post\Response400;

final class EmailApi extends SendGridSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/dns/email',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => Response400::class],
            connector: self::connection($connector, $server),
        );
    }
}
