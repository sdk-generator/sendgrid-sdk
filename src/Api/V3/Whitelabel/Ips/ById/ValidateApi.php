<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Whitelabel\Ips\ById;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Whitelabel\Ips\ById\Validate\Post\{Response200, Response404, Response500};
use \SendGridSDK\Headers\V3\Whitelabel\Ips\ById\Validate\Post;

final class ValidateApi extends SendGridSDK
{
    public static function postById(
        string $id,
        Post $headers = new Post(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/ips/{id}/validate',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
