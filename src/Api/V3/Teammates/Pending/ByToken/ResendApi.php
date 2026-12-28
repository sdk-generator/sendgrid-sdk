<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Teammates\Pending\ByToken;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Teammates\Pending\ByToken\Resend\Post\{Response200, Response404};
use \SendGridSDK\Headers\V3\Teammates\Pending\ByToken\Resend\Post;

final class ResendApi extends SendGridSDK
{
    public static function postByToken(
        string $token,
        Post $headers = new Post(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/teammates/pending/{token}/resend',
            path: new UriParams(['token' => $token]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
