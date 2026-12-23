<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListContactByEmailBody, ListContactByEmailResponse200, ListContactByEmailResponse500, McContactsErrorResponse
};

final class V3MarketingContactsSearchEmailsApi extends SendGridSDK
{
    public static function post(
        ListContactByEmailBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListContactByEmailResponse200 {
        /** @var ListContactByEmailResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/contacts/search/emails',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListContactByEmailResponse200::class, 400 => McContactsErrorResponse::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => ListContactByEmailResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
