<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\SpamReportsResponse;
use \SendGridSDK\DTO\DeleteSpamReportsBody;
use \SendGridSDK\Headers\OnBehalfOfHeaders650a29cd;
use \SendGridSDK\Query\ListSpamReportQuery;

final class V3SuppressionSpamReportsApi extends SendGridSDK
{
    public static function delete(
        DeleteSpamReportsBody|null $body = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/spam_reports',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        ?ListSpamReportQuery $query = null,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpamReportsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/spam_reports',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SpamReportsResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByEmail(
        string $email,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/suppression/spam_reports/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByEmail(
        string $email,
        OnBehalfOfHeaders650a29cd $headers = new OnBehalfOfHeaders650a29cd(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpamReportsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/suppression/spam_reports/{email}',
            path: new UriParams(['email' => $email]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SpamReportsResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
