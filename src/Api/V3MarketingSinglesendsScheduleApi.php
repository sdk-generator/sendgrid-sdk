<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    DeleteScheduledSingleSendResponse404, DeleteScheduledSingleSendResponse500, ScheduleSingleSendBody,
    ScheduleSingleSendResponse201, ScheduleSingleSendResponse404, ScheduleSingleSendResponse500, SinglesendSchedule
};

final class V3MarketingSinglesendsScheduleApi extends SendGridSDK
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
            responses: [200 => SinglesendSchedule::class, 404 => DeleteScheduledSingleSendResponse404::class, 500 => DeleteScheduledSingleSendResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        ScheduleSingleSendBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ScheduleSingleSendResponse201 {
        /** @var ScheduleSingleSendResponse201 $result */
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
            responses: [201 => ScheduleSingleSendResponse201::class, 404 => ScheduleSingleSendResponse404::class, 500 => ScheduleSingleSendResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
