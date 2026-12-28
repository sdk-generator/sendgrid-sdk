<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Singlesends\ById;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\SinglesendSchedule;
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Put;
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Delete\{Response404, Response500};
use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Put\{
    Response201, Response404 as PutResponse404, Response500 as PutResponse500
};

final class ScheduleApi extends SendGridSDK
{
    public static function deleteById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SinglesendSchedule {
        /** @var SinglesendSchedule $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/marketing/singlesends/{id}/schedule',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SinglesendSchedule::class, 404 => Response404::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        Put|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/marketing/singlesends/{id}/schedule',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class, 404 => PutResponse404::class, 500 => PutResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
