<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Campaigns\ByCampaignId\Schedules;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\LmcCampaignsErrorResponse;
use \SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Test\Post;
use \SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Schedules\Test\Post\Response201;
use \SendGridSDK\Headers\V3\Campaigns\ByCampaignId\Schedules\Test\Post as TestPost;

final class TestApi extends SendGridSDK
{
    public static function postByCampaignId(
        int $campaign_id,
        Post|null $body = null,
        TestPost $headers = new TestPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => LmcCampaignsErrorResponse::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
