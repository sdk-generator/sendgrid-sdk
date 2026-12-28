<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Recipients;

use \Closure;
use \UnexpectedValueException;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{RecipientsDataErasureEraseRecipientsRequest, RecipientsDataErasureJobId};
use \SendGridSDK\DTOs\V3\Recipients\Erasejob\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response403 as PostResponse403, Response404 as
    PostResponse404, Response500 as PostResponse500
};
use \SendGridSDK\Headers\V3\Recipients\Erasejob\Post;
use \SendGridSDK\Headers\V3\Recipients\Erasejob\Post\{
    Response400, Response401, Response403, Response404, Response429, Response500
};

final class ErasejobApi extends SendGridSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response400::fromResponse() HTTP 400
     * @see Response401::fromResponse() HTTP 401
     * @see Response403::fromResponse() HTTP 403
     * @see Response404::fromResponse() HTTP 404
     * @see Response429::fromResponse() HTTP 429
     * @see Response500::fromResponse() HTTP 500
     */
    public static function post(
        RecipientsDataErasureEraseRecipientsRequest $body,
        Post $headers = new Post(),
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): RecipientsDataErasureJobId {
        /** @var RecipientsDataErasureJobId $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/recipients/erasejob',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [202 => RecipientsDataErasureJobId::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 403 => PostResponse403::class, 404 => PostResponse404::class, 429 => null, 500 => PostResponse500::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
