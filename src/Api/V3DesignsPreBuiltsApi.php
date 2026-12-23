<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ApiErrors, DesignDuplicateInput, DesignOutput, ListPreBuiltDesignResponse200};
use \SendGridSDK\Query\PageSizePageTokenSummaryQuery;

final class V3DesignsPreBuiltsApi extends SendGridSDK
{
    public static function get(
        ?PageSizePageTokenSummaryQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListPreBuiltDesignResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/designs/pre-builts',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListPreBuiltDesignResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DesignOutput {
        /** @var DesignOutput $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/designs/pre-builts/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => DesignOutput::class, 400 => ApiErrors::class, 404 => ApiErrors::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postById(
        string $id,
        DesignDuplicateInput|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DesignOutput {
        /** @var DesignOutput $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/designs/pre-builts/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => DesignOutput::class, 400 => ApiErrors::class, 404 => ApiErrors::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
