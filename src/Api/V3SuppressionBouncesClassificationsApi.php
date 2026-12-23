<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    GetSuppressionBouncesClassificationsResponse200, ListSuppressionBouncesClassificationsResponse200,
    SuppressionsErrorResponse
};
use \SendGridSDK\Headers\{AcceptOnBehalfOfHeaders0f554899, AcceptOnBehalfOfHeaders84968f38};
use \SendGridSDK\Path\ClassificationPath;
use \SendGridSDK\Query\EndDateStartDateQuery;

final class V3SuppressionBouncesClassificationsApi extends SendGridSDK
{
    public static function get(
        ?EndDateStartDateQuery $query = null,
        AcceptOnBehalfOfHeaders0f554899 $headers = new AcceptOnBehalfOfHeaders0f554899(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSuppressionBouncesClassificationsResponse200 {
        /** @var ListSuppressionBouncesClassificationsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/suppression/bounces/classifications',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSuppressionBouncesClassificationsResponse200::class, 401 => SuppressionsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByClassification(
        ClassificationPath $path,
        ?EndDateStartDateQuery $query = null,
        AcceptOnBehalfOfHeaders84968f38 $headers = new AcceptOnBehalfOfHeaders84968f38(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetSuppressionBouncesClassificationsResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/bounces/classifications/{classification}',
            path: $path,
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetSuppressionBouncesClassificationsResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
