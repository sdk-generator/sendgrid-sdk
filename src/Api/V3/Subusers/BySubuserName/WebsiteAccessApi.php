<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Subusers\BySubuserName;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Subusers\BySubuserName\WebsiteAccess\Patch;

final class WebsiteAccessApi extends SendGridSDK
{
    public static function patchBySubuserName(
        string $subuser_name,
        Patch|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::PATCH,
            uri: '/v3/subusers/{subuser_name}/website_access',
            path: new UriParams(['subuser_name' => $subuser_name]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }
}
