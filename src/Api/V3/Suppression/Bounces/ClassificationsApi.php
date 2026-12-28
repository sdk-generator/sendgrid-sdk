<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Suppression\Bounces;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\SuppressionsErrorResponse;
use \SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\ByClassification\Get\Response200 as GetResponse200;
use \SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\Get\Response200;
use \SendGridSDK\Headers\V3\Suppression\Bounces\Classifications\Get as ClassificationsGet;
use \SendGridSDK\Headers\V3\Suppression\Bounces\Classifications\ByClassification\Get as ClassificationsByClassificationGet;
use \SendGridSDK\Path\V3\Suppression\Bounces\Classifications\ByClassification;
use \SendGridSDK\Query\V3\Suppression\Bounces\Classifications\Get;
use \SendGridSDK\Query\V3\Suppression\Bounces\Classifications\ByClassification\Get as ByClassificationGet;

final class ClassificationsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ClassificationsGet $headers = new ClassificationsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 401 => SuppressionsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByClassification(
        ByClassification $path,
        ?ByClassificationGet $query = null,
        ClassificationsByClassificationGet $headers = new ClassificationsByClassificationGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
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
            responses: [200 => GetResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
