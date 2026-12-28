<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Sso;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\SsoErrorResponse;
use \SendGridSDK\DTOs\SsoCertificateBody;
use \SendGridSDK\DTOs\V3\Sso\Certificates\Post;
use \SendGridSDK\DTOs\V3\Sso\Certificates\ByCertId\Patch;

final class CertificatesApi extends SendGridSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SsoCertificateBody {
        /** @var SsoCertificateBody $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/sso/certificates',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SsoCertificateBody::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCertId(
        string $cert_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SsoCertificateBody {
        /** @var SsoCertificateBody $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/sso/certificates/{cert_id}',
            path: new UriParams(['cert_id' => $cert_id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SsoCertificateBody::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCertId(
        string $cert_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SsoCertificateBody {
        /** @var SsoCertificateBody $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/sso/certificates/{cert_id}',
            path: new UriParams(['cert_id' => $cert_id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SsoCertificateBody::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCertId(
        string $cert_id,
        Patch|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SsoCertificateBody {
        /** @var SsoCertificateBody $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/sso/certificates/{cert_id}',
            path: new UriParams(['cert_id' => $cert_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SsoCertificateBody::class, 400 => SsoErrorResponse::class, 401 => SsoErrorResponse::class, 403 => SsoErrorResponse::class, 429 => SsoErrorResponse::class, 500 => SsoErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
