<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    McContactsErrorResponse, SearchContactBody, SearchContactResponse200, SearchContactResponse400,
    SearchContactResponse500
};

final class V3MarketingContactsSearchApi extends SendGridSDK
{
    public static function post(
        SearchContactBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SearchContactResponse200 {
        /** @var SearchContactResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/contacts/search',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SearchContactResponse200::class, 400 => SearchContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 408 => null, 500 => SearchContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
