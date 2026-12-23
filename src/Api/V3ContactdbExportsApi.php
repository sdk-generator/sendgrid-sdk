<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ExportRecipientBody, ExportRecipientResponse202, ExportRecipientResponse400, ExportRecipientResponse500,
    GetExportRecipientResponse400, GetExportRecipientResponse500, ListExportRecipientResponse200,
    ListExportRecipientResponse400, ListExportRecipientResponse500, LmcContactdbErrorResponse, RecipientExport
};

final class V3ContactdbExportsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListExportRecipientResponse200 {
        /** @var ListExportRecipientResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/exports',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListExportRecipientResponse200::class, 400 => ListExportRecipientResponse400::class, 401 => LmcContactdbErrorResponse::class, 403 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class, 500 => ListExportRecipientResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        ExportRecipientBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ExportRecipientResponse202 {
        /** @var ExportRecipientResponse202 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/exports',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => ExportRecipientResponse202::class, 400 => ExportRecipientResponse400::class, 401 => LmcContactdbErrorResponse::class, 403 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class, 500 => ExportRecipientResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): RecipientExport {
        /** @var RecipientExport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/exports/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => RecipientExport::class, 400 => GetExportRecipientResponse400::class, 401 => LmcContactdbErrorResponse::class, 403 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class, 500 => GetExportRecipientResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
