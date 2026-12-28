<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Validations;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Validations\Email\Post;
use \SendGridSDK\DTOs\V3\Validations\Email\Post\Response200;

final class EmailApi extends SendGridSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/validations/email',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
