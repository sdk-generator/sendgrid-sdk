<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    Campaigns2xx, GetCampaignResponse200, ListCampaignResponse200, LmcCampaignsErrorResponse, PostCampaignsRequest,
    UpdateCampaignBody
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListCampaignQuery;

final class V3CampaignsApi extends SendGridSDK
{
    public static function get(
        ?ListCampaignQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListCampaignResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/campaigns',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListCampaignResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        PostCampaignsRequest|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Campaigns2xx {
        /** @var Campaigns2xx $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/campaigns',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Campaigns2xx::class, 400 => LmcCampaignsErrorResponse::class, 401 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCampaignId(
        int $campaign_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/campaigns/{campaign_id}',
            path: new UriParams(['campaign_id' => $campaign_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => stdClass::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByCampaignId(
        int $campaign_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetCampaignResponse200 {
        /** @var GetCampaignResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/campaigns/{campaign_id}',
            path: new UriParams(['campaign_id' => $campaign_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetCampaignResponse200::class, 401 => stdClass::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCampaignId(
        int $campaign_id,
        UpdateCampaignBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Campaigns2xx {
        /** @var Campaigns2xx $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/campaigns/{campaign_id}',
            path: new UriParams(['campaign_id' => $campaign_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Campaigns2xx::class, 400 => LmcCampaignsErrorResponse::class, 401 => LmcCampaignsErrorResponse::class, 403 => LmcCampaignsErrorResponse::class, 404 => LmcCampaignsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
