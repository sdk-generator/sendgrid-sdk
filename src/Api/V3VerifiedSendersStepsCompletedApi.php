<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListVerifiedSenderStepsCompletedResponse200, ListVerifiedSenderStepsCompletedResponse500,
    VerifiedSendersErrorResponse
};

final class V3VerifiedSendersStepsCompletedApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListVerifiedSenderStepsCompletedResponse200 {
        /** @var ListVerifiedSenderStepsCompletedResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/verified_senders/steps_completed',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListVerifiedSenderStepsCompletedResponse200::class, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => VerifiedSendersErrorResponse::class, 500 => ListVerifiedSenderStepsCompletedResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
