<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Campaigns\ByCampaignId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\LmcCampaignsErrorResponse;
use \SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\{Patch, Post};
use \SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Get\Response200;
use \SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Patch\Response200 as PatchResponse200;
use \SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Post\Response201;
use \SendGridSDK\Headers\V3\Campaigns\ByCampaignId\Schedules\{
    Delete, Get, Patch as SchedulesPatch, Post as SchedulesPost
};

final class SchedulesApi extends SendGridSDK
{
    public static function deleteByCampaignId(
        int $campaign_id,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/campaigns/{campaign_id}/schedules',
            path: new UriParams(['campaign_id' => $campaign_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 403 => LmcCampaignsErrorResponse::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByCampaignId(
        int $campaign_id,
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/campaigns/{campaign_id}/schedules',
            path: new UriParams(['campaign_id' => $campaign_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCampaignId(
        int $campaign_id,
        Patch|null $body = null,
        SchedulesPatch $headers = new SchedulesPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PatchResponse200 {
        /** @var PatchResponse200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/campaigns/{campaign_id}/schedules',
            path: new UriParams(['campaign_id' => $campaign_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PatchResponse200::class, 400 => LmcCampaignsErrorResponse::class, 403 => LmcCampaignsErrorResponse::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByCampaignId(
        int $campaign_id,
        Post|null $body = null,
        SchedulesPost $headers = new SchedulesPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/campaigns/{campaign_id}/schedules',
            path: new UriParams(['campaign_id' => $campaign_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class, 400 => LmcCampaignsErrorResponse::class, 401 => LmcCampaignsErrorResponse::class, 403 => LmcCampaignsErrorResponse::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
