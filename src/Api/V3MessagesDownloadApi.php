<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    DownloadCsvResponse200, DownloadCsvResponse404, DownloadCsvResponse500, RequestCsvResponse202,
    RequestCsvResponse400, RequestCsvResponse429, RequestCsvResponse500
};
use \SendGridSDK\Query\RequestCsvQuery;

final class V3MessagesDownloadApi extends SendGridSDK
{
    public static function post(
        ?RequestCsvQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): RequestCsvResponse202 {
        /** @var RequestCsvResponse202 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/messages/download',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => RequestCsvResponse202::class, 400 => RequestCsvResponse400::class, 429 => RequestCsvResponse429::class, 500 => RequestCsvResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByDownloadUuid(
        string $download_uuid,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DownloadCsvResponse200 {
        /** @var DownloadCsvResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/messages/download/{download_uuid}',
            path: new UriParams(['download_uuid' => $download_uuid]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => DownloadCsvResponse200::class, 404 => DownloadCsvResponse404::class, 500 => DownloadCsvResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
