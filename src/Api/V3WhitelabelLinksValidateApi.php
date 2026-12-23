<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ValidateBrandedLinkResponse200, ValidateBrandedLinkResponse500};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3WhitelabelLinksValidateApi extends SendGridSDK
{
    public static function postById(
        int $id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ValidateBrandedLinkResponse200 {
        /** @var ValidateBrandedLinkResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/whitelabel/links/{id}/validate',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ValidateBrandedLinkResponse200::class, 500 => ValidateBrandedLinkResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
