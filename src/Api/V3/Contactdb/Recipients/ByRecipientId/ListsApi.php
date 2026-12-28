<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Contactdb\Recipients\ByRecipientId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\LmcContactdbErrorResponse;
use \SendGridSDK\DTOs\V3\Contactdb\Recipients\ByRecipientId\Lists\Get\Response200;
use \SendGridSDK\Headers\V3\Contactdb\Recipients\ByRecipientId\Lists\Get;

final class ListsApi extends SendGridSDK
{
    public static function getByRecipientId(
        string $recipient_id,
        Get $headers = new Get(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
