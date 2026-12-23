<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{LmcCampaignsErrorResponse, SendTestCampaignBody, SendTestCampaignResponse201};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3CampaignsSchedulesTestApi extends SendGridSDK
{
    public static function postByCampaignId(
        int $campaign_id,
        SendTestCampaignBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SendTestCampaignResponse201 {
        /** @var SendTestCampaignResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/campaigns/{campaign_id}/schedules/test',
            path: new UriParams(['campaign_id' => $campaign_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => SendTestCampaignResponse201::class, 400 => LmcCampaignsErrorResponse::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
