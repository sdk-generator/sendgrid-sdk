<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ContactImport, GetImportContactResponse400, GetImportContactResponse500, ImportContactBody,
    ImportContactResponse200, ImportContactResponse400, ImportContactResponse404, ImportContactResponse500,
    McContactsErrorResponse
};

final class V3MarketingContactsImportsApi extends SendGridSDK
{
    public static function put(
        ImportContactBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ImportContactResponse200 {
        /** @var ImportContactResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/marketing/contacts/imports',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ImportContactResponse200::class, 400 => ImportContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => ImportContactResponse404::class, 500 => ImportContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactImport {
        /** @var ContactImport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/contacts/imports/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactImport::class, 400 => GetImportContactResponse400::class, 401 => McContactsErrorResponse::class, 403 => McContactsErrorResponse::class, 404 => McContactsErrorResponse::class, 500 => GetImportContactResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
