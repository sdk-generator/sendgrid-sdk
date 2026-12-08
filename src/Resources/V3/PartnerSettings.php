<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3;

final class PartnerSettings extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/partner_settings',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Responses\\V3\\PartnerSettings\\Get',
    ];

    /**
     * Returns a list of all partner settings.
     *
     * **This endpoint allows you to retrieve a paginated list of all partner settings that you can enable.**
     *
     * You can use the `limit` query parameter to set the page size. If your list contains more items than the page size permits, you can make multiple requests.
     *
     * Use the `offset` query parameter to control the position in the list from which to start retrieving additional items.'
     *
     */
    public function get(?\SendGridSDK\Params\Query\V3\PartnerSettings\Get $query = null, ?\SendGridSDK\Headers\V3\PartnerSettings\Get $headers = null): \SendGridSDK\Responses\V3\PartnerSettings\Get
    {
        /** @var \SendGridSDK\Responses\V3\PartnerSettings\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
