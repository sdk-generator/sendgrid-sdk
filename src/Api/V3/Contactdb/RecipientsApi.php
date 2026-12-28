<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Contactdb;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\V3\Contactdb\Recipients\{Patch, Post};
use \SendGridSDK\DTOs\{ContactdbRecipient200, ContactdbRecipientResponse201, LmcContactdbErrorResponse};
use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Get\Response200;
use \SendGridSDK\Headers\V3\Contactdb\Recipients\{
    Delete, Get as RecipientsGet, Patch as RecipientsPatch, Post as RecipientsPost
};
use \SendGridSDK\Headers\V3\Contactdb\Recipients\ByRecipientId\{Delete as ByRecipientIdDelete, Get as ByRecipientIdGet};
use \SendGridSDK\Query\V3\Contactdb\Recipients\Get;

final class RecipientsApi extends SendGridSDK
{
    public static function delete(
        Strings|null $body = null,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): stdClass {
        /** @var stdClass $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v3/contactdb/recipients',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => stdClass::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function get(
        ?Get $query = null,
        RecipientsGet $headers = new RecipientsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/recipients',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => stdClass::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        Patch|null $body = null,
        RecipientsPatch $headers = new RecipientsPatch(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbRecipientResponse201 {
        /** @var ContactdbRecipientResponse201 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/contactdb/recipients',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => ContactdbRecipientResponse201::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        RecipientsPost $headers = new RecipientsPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbRecipientResponse201 {
        /** @var ContactdbRecipientResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/contactdb/recipients',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => ContactdbRecipientResponse201::class, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByRecipientId(
        string $recipient_id,
        ByRecipientIdDelete $headers = new ByRecipientIdDelete(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/contactdb/recipients/{recipient_id}',
            path: new UriParams(['recipient_id' => $recipient_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => LmcContactdbErrorResponse::class, 401 => LmcContactdbErrorResponse::class, 404 => LmcContactdbErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByRecipientId(
        string $recipient_id,
        ByRecipientIdGet $headers = new ByRecipientIdGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ContactdbRecipient200 {
        /** @var ContactdbRecipient200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/contactdb/recipients/{recipient_id}',
            path: new UriParams(['recipient_id' => $recipient_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ContactdbRecipient200::class, 400 => stdClass::class, 401 => LmcContactdbErrorResponse::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
