<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListSearchRecipientResponse200, LmcContactdbErrorResponse, SearchRecipientBody, SearchRecipientResponse200
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListSearchRecipientQuery;

final class V3ContactdbRecipientsSearchApi extends SendGridSDK
{
    public static function get(
        ?ListSearchRecipientQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSearchRecipientResponse200 {
        /** @var ListSearchRecipientResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/recipients/search',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSearchRecipientResponse200::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        SearchRecipientBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SearchRecipientResponse200 {
        /** @var SearchRecipientResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/recipients/search',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SearchRecipientResponse200::class, 400 => null],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
