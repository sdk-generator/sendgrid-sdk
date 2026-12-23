<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    GetScheduledCampaignResponse200, LmcCampaignsErrorResponse, ScheduleCampaignBody, ScheduleCampaignResponse201,
    UpdateScheduledCampaignBody, UpdateScheduledCampaignResponse200
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3CampaignsSchedulesApi extends SendGridSDK
{
    public static function deleteByCampaignId(
        int $campaign_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetScheduledCampaignResponse200 {
        /** @var GetScheduledCampaignResponse200 $result */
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
            responses: [200 => GetScheduledCampaignResponse200::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCampaignId(
        int $campaign_id,
        UpdateScheduledCampaignBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateScheduledCampaignResponse200 {
        /** @var UpdateScheduledCampaignResponse200 $result */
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
            responses: [200 => UpdateScheduledCampaignResponse200::class, 400 => LmcCampaignsErrorResponse::class, 403 => LmcCampaignsErrorResponse::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByCampaignId(
        int $campaign_id,
        ScheduleCampaignBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ScheduleCampaignResponse201 {
        /** @var ScheduleCampaignResponse201 $result */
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
            responses: [201 => ScheduleCampaignResponse201::class, 400 => LmcCampaignsErrorResponse::class, 401 => LmcCampaignsErrorResponse::class, 403 => LmcCampaignsErrorResponse::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
