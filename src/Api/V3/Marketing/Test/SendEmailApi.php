<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Test;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\McTestErrorResponse;
use \SendGridSDK\DTOs\V3\Marketing\Test\SendEmail\Post;

final class SendEmailApi extends SendGridSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): stdClass {
        /** @var stdClass $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/test/send_email',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => stdClass::class, 400 => McTestErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
