<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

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
    Response200, Response400 as Response4002, Response401 as Response4012, Response403 as Response4032, Response404 as
    Response4042, Response500 as Response5002, Response502 as Response5022, Response503 as Response5032, Response504 as
    Response5042
};
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post\{
    Response201, Response400 as Response4003, Response401 as Response4013, Response403 as Response4033, Response404 as
    Response4043, Response500 as Response5003, Response502 as Response5023, Response503 as Response5033, Response504 as
    Response5043
};
use \SendGridSDK\Query\ListAccountIpsQuery;

final class V3PartnersAccountsIpsApi extends SendGridSDK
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
        ?ListAccountIpsQuery $query = null,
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
            responses: [200 => Response200::class, 400 => Response4002::class, 401 => Response4012::class, 403 => Response4032::class, 404 => Response4042::class, 500 => Response5002::class, 502 => Response5022::class, 503 => Response5032::class, 504 => Response5042::class],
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
            responses: [201 => Response201::class, 400 => Response4003::class, 401 => Response4013::class, 403 => Response4033::class, 404 => Response4043::class, 500 => Response5003::class, 502 => Response5023::class, 503 => Response5033::class, 504 => Response5043::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
