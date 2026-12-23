<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\{ListSsoIntegrationCertificateResponse200, SsoErrorResponse};

final class V3SsoIntegrationsCertificatesApi extends SendGridSDK
{
    public static function getByIntegrationId(
        string $integration_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSsoIntegrationCertificateResponse200 {
        /** @var ListSsoIntegrationCertificateResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/sso/integrations/{integration_id}/certificates',
            path: new UriParams(['integration_id' => $integration_id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSsoIntegrationCertificateResponse200::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
