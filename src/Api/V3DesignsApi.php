<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ApiError, ApiErrors, DesignDuplicateInput, DesignInput, DesignOutput};
use \SendGridSDK\DTOs\V3\Designs\ById\Patch;
use \SendGridSDK\DTOs\V3\Designs\Get\Response200;
use \SendGridSDK\Query\PageSizePageTokenSummaryQuery;

final class V3DesignsApi extends SendGridSDK
{
    public static function get(
        ?PageSizePageTokenSummaryQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/designs',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        DesignInput|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DesignOutput {
        /** @var DesignOutput $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/designs',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => DesignOutput::class, 400 => ApiErrors::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/designs/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => ApiErrors::class, 404 => ApiErrors::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DesignOutput {
        /** @var DesignOutput $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/designs/{id}',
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

    public static function patchById(
        string $id,
        Patch|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DesignOutput {
        /** @var DesignOutput $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/designs/{id}',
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

    public static function postById(
        string $id,
        DesignDuplicateInput|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DesignOutput {
        /** @var DesignOutput $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/designs/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => DesignOutput::class, 400 => ApiError::class, 404 => ApiErrors::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
