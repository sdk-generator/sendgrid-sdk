<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ContactExport, ExportContactBody, ExportContactResponse202, ExportContactResponse400, ExportContactResponse500,
    GetExportContactResponse400, GetExportContactResponse500, ListExportContactResponse200,
    ListExportContactResponse400, ListExportContactResponse500, McContactsErrorResponse
};

final class V3MarketingContactsExportsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListExportContactResponse200 {
        /** @var ListExportContactResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/exports',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListExportContactResponse200::class, 400 => ListExportContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => ListExportContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        ExportContactBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ExportContactResponse202 {
        /** @var ExportContactResponse202 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/marketing/contacts/exports',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => ExportContactResponse202::class, 400 => ExportContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => ExportContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactExport {
        /** @var ContactExport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/exports/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactExport::class, 400 => GetExportContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => GetExportContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
