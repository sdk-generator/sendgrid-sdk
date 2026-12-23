<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListVerifiedSenderDomainResponse200, ListVerifiedSenderDomainResponse500, VerifiedSendersErrorResponse
};

final class V3VerifiedSendersDomainsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListVerifiedSenderDomainResponse200 {
        /** @var ListVerifiedSenderDomainResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/verified_senders/domains',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListVerifiedSenderDomainResponse200::class, 401 => VerifiedSendersErrorResponse::class, 403 => VerifiedSendersErrorResponse::class, 404 => VerifiedSendersErrorResponse::class, 500 => ListVerifiedSenderDomainResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
