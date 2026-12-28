<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Partners\Accounts\ByAccountID;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\{Delete, Post};
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Delete\{
    Response400, Response401, Response403, Response404, Response500, Response502, Response503, Response504
};
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get\{
    Response200, Response400 as GetResponse400, Response401 as GetResponse401, Response403 as GetResponse403,
    Response404 as GetResponse404, Response500 as GetResponse500, Response502 as GetResponse502, Response503 as
    GetResponse503, Response504 as GetResponse504
};
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post\{
    Response201, Response400 as PostResponse400, Response401 as PostResponse401, Response403 as PostResponse403,
    Response404 as PostResponse404, Response500 as PostResponse500, Response502 as PostResponse502, Response503 as
    PostResponse503, Response504 as PostResponse504
};
use \SendGridSDK\Query\V3\Partners\Accounts\ByAccountID\Ips\Get;

final class IpsApi extends SendGridSDK
{
    public static function deleteByAccountID(
        string $accountID,
        Delete $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/partners/accounts/{accountID}/ips',
            path: new UriParams(['accountID' => $accountID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class, 502 => Response502::class, 503 => Response503::class, 504 => Response504::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByAccountID(
        string $accountID,
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/partners/accounts/{accountID}/ips',
            path: new UriParams(['accountID' => $accountID]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 403 => GetResponse403::class, 404 => GetResponse404::class, 500 => GetResponse500::class, 502 => GetResponse502::class, 503 => GetResponse503::class, 504 => GetResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByAccountID(
        string $accountID,
        Post $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/partners/accounts/{accountID}/ips',
            path: new UriParams(['accountID' => $accountID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 403 => PostResponse403::class, 404 => PostResponse404::class, 500 => PostResponse500::class, 502 => PostResponse502::class, 503 => PostResponse503::class, 504 => PostResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
