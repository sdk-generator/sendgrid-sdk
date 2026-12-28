<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Messages;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Messages\Download\ByDownloadUuid\Get\{Response200, Response404, Response500 as GetResponse500};
use \SendGridSDK\DTOs\V3\Messages\Download\Post\{Response202, Response400, Response429, Response500};
use \SendGridSDK\Query\V3\Messages\Download\Post;

final class DownloadApi extends SendGridSDK
{
    public static function post(
        ?Post $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response202 {
        /** @var Response202 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/messages/download',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => Response202::class, 400 => Response400::class, 429 => Response429::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByDownloadUuid(
        string $download_uuid,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/messages/download/{download_uuid}',
            path: new UriParams(['download_uuid' => $download_uuid]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response404::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
