<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{ValidateEmailBody, ValidateEmailResponse200};

final class V3ValidationsEmailApi extends SendGridSDK
{
    public static function post(
        ValidateEmailBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ValidateEmailResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/validations/email',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ValidateEmailResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
