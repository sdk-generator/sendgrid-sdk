<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{GetRecipientListResponse200, LmcContactdbErrorResponse};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3ContactdbRecipientsListsApi extends SendGridSDK
{
    public static function getByRecipientId(
        string $recipient_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetRecipientListResponse200 {
        /** @var GetRecipientListResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/recipients/{recipient_id}/lists',
            path: new UriParams(['recipient_id' => $recipient_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetRecipientListResponse200::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
