<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    EraseRecipientEmailDataResponse400, EraseRecipientEmailDataResponse401, EraseRecipientEmailDataResponse403,
    EraseRecipientEmailDataResponse404, EraseRecipientEmailDataResponse500, RecipientsDataErasureEraseRecipientsRequest,
    RecipientsDataErasureJobId
};
use \SendGridSDK\Headers\{
    EraseRecipientEmailDataResponse400Headers, EraseRecipientEmailDataResponse401Headers,
    EraseRecipientEmailDataResponse403Headers, EraseRecipientEmailDataResponse404Headers,
    EraseRecipientEmailDataResponse429Headers, EraseRecipientEmailDataResponse500Headers, OnBehalfOfHeaders08248966
};

final class V3RecipientsErasejobApi extends SendGridSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see EraseRecipientEmailDataResponse400Headers::fromResponse() HTTP 400
     * @see EraseRecipientEmailDataResponse401Headers::fromResponse() HTTP 401
     * @see EraseRecipientEmailDataResponse403Headers::fromResponse() HTTP 403
     * @see EraseRecipientEmailDataResponse404Headers::fromResponse() HTTP 404
     * @see EraseRecipientEmailDataResponse429Headers::fromResponse() HTTP 429
     * @see EraseRecipientEmailDataResponse500Headers::fromResponse() HTTP 500
     */
    public static function post(
        RecipientsDataErasureEraseRecipientsRequest $body,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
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
            responses: [202 => RecipientsDataErasureJobId::class, 400 => EraseRecipientEmailDataResponse400::class, 401 => EraseRecipientEmailDataResponse401::class, 403 => EraseRecipientEmailDataResponse403::class, 404 => EraseRecipientEmailDataResponse404::class, 429 => null, 500 => EraseRecipientEmailDataResponse500::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
