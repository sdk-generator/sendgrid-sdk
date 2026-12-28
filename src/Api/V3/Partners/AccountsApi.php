<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Partners;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\AccountProvisioningAccountId;
use \SendGridSDK\DTOs\V3\Partners\Accounts\Post;
use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Delete\{
    Response400 as DeleteResponse400, Response401 as DeleteResponse401, Response403 as DeleteResponse403, Response404 as
    DeleteResponse404, Response500 as DeleteResponse500, Response502 as DeleteResponse502, Response503 as
    DeleteResponse503, Response504 as DeleteResponse504
};
use \SendGridSDK\DTOs\V3\Partners\Accounts\Get\{
    Response200, Response400, Response401, Response403, Response404, Response500, Response502, Response503, Response504
};
use \SendGridSDK\DTOs\V3\Partners\Accounts\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response403 as PostResponse403, Response500 as
    PostResponse500, Response502 as PostResponse502, Response503 as PostResponse503, Response504 as PostResponse504
};
use \SendGridSDK\Headers\V3\Partners\Accounts\Post as AccountsPost;
use \SendGridSDK\Query\V3\Partners\Accounts\Get;

final class AccountsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/partners/accounts',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class, 500 => Response500::class, 502 => Response502::class, 503 => Response503::class, 504 => Response504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post $body,
        AccountsPost $headers = new AccountsPost(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AccountProvisioningAccountId {
        /** @var AccountProvisioningAccountId $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/partners/accounts',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => AccountProvisioningAccountId::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 403 => PostResponse403::class, 500 => PostResponse500::class, 502 => PostResponse502::class, 503 => PostResponse503::class, 504 => PostResponse504::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByAccountID(
        string $accountID,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/partners/accounts/{accountID}',
            path: new UriParams(['accountID' => $accountID]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => DeleteResponse400::class, 401 => DeleteResponse401::class, 403 => DeleteResponse403::class, 404 => DeleteResponse404::class, 500 => DeleteResponse500::class, 502 => DeleteResponse502::class, 503 => DeleteResponse503::class, 504 => DeleteResponse504::class],
            connector: self::connection($connector, $server),
        );
    }
}
